<?php

namespace Modules\SIGAC\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\SICA\Entities\Person;
use Modules\SIGAC\Entities\EnvironmentInstructorProgram;
use Modules\SIGAC\Entities\InstructorProgram;
use Modules\SIGAC\Entities\Key;
use Modules\SIGAC\Entities\KeyMovement;
use Modules\SIGAC\Entities\WheelSlot;

class KeyDispenseService
{
    public function authenticateAndDispense(string $biometricCode): array
    {
        $now = Carbon::now();

        return DB::transaction(function () use ($biometricCode, $now) {
            $person = Person::whereNull('deleted_at')
                ->where('biometric_code', $biometricCode)
                ->lockForUpdate()
                ->first();

            if (!$person) {
                return [
                    'authorized' => false,
                    'reason' => 'PERSON_NOT_FOUND',
                ];
            }

            $instructorProgram = InstructorProgram::whereHas('instructor_program_people', function ($query) use ($person) {
                $query->where('person_id', $person->id);
            })
                ->whereDate('date', $now->toDateString())
                ->where('start_time', '<=', $now->format('H:i:s'))
                ->where('end_time', '>=', $now->format('H:i:s'))
                ->lockForUpdate()
                ->first();

            if (!$instructorProgram) {
                return [
                    'authorized' => false,
                    'reason' => 'NO_ACTIVE_SCHEDULE',
                ];
            }

            $environmentLink = EnvironmentInstructorProgram::with('environment')
                ->where('instructor_program_id', $instructorProgram->id)
                ->lockForUpdate()
                ->first();

            if (!$environmentLink || !$environmentLink->environment) {
                return [
                    'authorized' => false,
                    'reason' => 'NO_ENVIRONMENT_ASSIGNED',
                ];
            }

            $availableKey = Key::where('status', Key::STATUS_AVAILABLE)
                ->whereHas('environmentKeys', function ($query) use ($environmentLink) {
                    $query->where('environment_id', $environmentLink->environment_id);
                })
                ->lockForUpdate()
                ->first();

            if (!$availableKey) {
                return [
                    'authorized' => false,
                    'reason' => 'NO_AVAILABLE_KEYS',
                ];
            }

            $slot = WheelSlot::where('current_key_id', $availableKey->id)
                ->where('status', WheelSlot::STATUS_READY)
                ->lockForUpdate()
                ->first();

            if (!$slot) {
                return [
                    'authorized' => false,
                    'reason' => 'NO_SLOT_READY',
                ];
            }

            $availableKey->status = Key::STATUS_IN_USE;
            $availableKey->save();

            $slot->status = WheelSlot::STATUS_BUSY;
            $slot->save();

            KeyMovement::create([
                'key_id' => $availableKey->id,
                'person_id' => $person->id,
                'instructor_program_id' => $instructorProgram->id,
                'environment_id' => $environmentLink->environment_id,
                'wheel_slot_id' => $slot->id,
                'action' => KeyMovement::ACTION_DISPENSE,
            ]);

            return [
                'authorized' => true,
                'person_id' => $person->id,
                'instructor_program_id' => $instructorProgram->id,
                'environment' => [
                    'id' => $environmentLink->environment->id,
                    'name' => $environmentLink->environment->name,
                ],
                'key' => [
                    'id' => $availableKey->id,
                ],
                'slot' => [
                    'id' => $slot->id,
                    'slot_number' => $slot->slot_number,
                    'angle_deg' => $slot->angle_deg,
                ],
                'command' => [
                    'action' => KeyMovement::ACTION_DISPENSE,
                    'rotate_to' => $slot->angle_deg,
                ],
            ];
        });
    }

    public function confirmDispense(int $keyId, int $slotId): array
    {
        return DB::transaction(function () use ($keyId, $slotId) {
            $key = Key::lockForUpdate()->find($keyId);
            $slot = WheelSlot::lockForUpdate()->find($slotId);

            if (!$key || !$slot) {
                return [
                    'confirmed' => false,
                    'reason' => 'NOT_FOUND',
                ];
            }

            if ($slot->current_key_id !== $key->id) {
                return [
                    'confirmed' => false,
                    'reason' => 'SLOT_KEY_MISMATCH',
                ];
            }

            if ($key->status !== Key::STATUS_IN_USE) {
                $key->status = Key::STATUS_IN_USE;
                $key->save();
            }

            if ($slot->status !== WheelSlot::STATUS_BUSY) {
                $slot->status = WheelSlot::STATUS_BUSY;
                $slot->save();
            }

            return [
                'confirmed' => true,
                'slot' => [
                    'id' => $slot->id,
                    'slot_number' => $slot->slot_number,
                ],
            ];
        });
    }

    public function returnKey(string $biometricCode, int $keyId, int $slotId): array
    {
        return DB::transaction(function () use ($biometricCode, $keyId, $slotId) {
            $person = Person::whereNull('deleted_at')
                ->where('biometric_code', $biometricCode)
                ->lockForUpdate()
                ->first();

            if (!$person) {
                return [
                    'returned' => false,
                    'reason' => 'PERSON_NOT_FOUND',
                ];
            }

            $key = Key::lockForUpdate()->find($keyId);
            $slot = WheelSlot::lockForUpdate()->find($slotId);

            if (!$key || !$slot) {
                return [
                    'returned' => false,
                    'reason' => 'NOT_FOUND',
                ];
            }

            if ($slot->current_key_id !== $key->id) {
                return [
                    'returned' => false,
                    'reason' => 'SLOT_KEY_MISMATCH',
                ];
            }

            $key->status = Key::STATUS_AVAILABLE;
            $key->save();

            $slot->status = WheelSlot::STATUS_READY;
            $slot->save();

            $latestMovement = KeyMovement::where('key_id', $key->id)
                ->where('person_id', $person->id)
                ->latest('id')
                ->first();

            KeyMovement::create([
                'key_id' => $key->id,
                'person_id' => $person->id,
                'instructor_program_id' => $latestMovement ? $latestMovement->instructor_program_id : null,
                'environment_id' => $latestMovement ? $latestMovement->environment_id : null,
                'wheel_slot_id' => $slot->id,
                'action' => KeyMovement::ACTION_RETURN,
            ]);

            return [
                'returned' => true,
                'key' => [
                    'id' => $key->id,
                ],
                'slot' => [
                    'id' => $slot->id,
                    'slot_number' => $slot->slot_number,
                    'angle_deg' => $slot->angle_deg,
                ],
                'command' => [
                    'action' => KeyMovement::ACTION_RETURN,
                    'rotate_to' => $slot->angle_deg,
                ],
            ];
        });
    }
}
