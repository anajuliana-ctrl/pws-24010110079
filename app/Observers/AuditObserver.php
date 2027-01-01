<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private array $excluded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function created(Model $model): void
    {
        $changes = [];
        foreach ($model->getAttributes() as $key => $value) {
            if (in_array($key, $this->excluded, true)) {
                continue;
            }
            $changes[$key] = ['old' => null, 'new' => $value];
        }

        $this->writeLog($model, 'created', $changes);
    }

    public function updated(Model $model): void
    {
        $changes = [];
        foreach ($model->getChanges() as $key => $newValue) {
            if (in_array($key, $this->excluded, true)) {
                continue;
            }
            $changes[$key] = [
                'old' => $model->getOriginal($key),
                'new' => $newValue,
            ];
        }

        // Penting: Saat restore(), hanya deleted_at yang berubah sehingga $changes kosong.
        // Jangan tulis log updated agar hanya event restored yang tercatat.
        if (empty($changes)) {
            return;
        }

        $this->writeLog($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $changes = [];
        foreach ($model->getOriginal() as $key => $value) {
            if (in_array($key, $this->excluded, true)) {
                continue;
            }
            $changes[$key] = ['old' => $value, 'new' => null];
        }

        $this->writeLog($model, 'deleted', $changes);
    }

    public function restored(Model $model): void
    {
        $changes = [];
        foreach ($model->getAttributes() as $key => $value) {
            if (in_array($key, $this->excluded, true)) {
                continue;
            }
            $changes[$key] = ['old' => null, 'new' => $value];
        }

        $this->writeLog($model, 'restored', $changes);
    }

    private function writeLog(Model $model, string $action, array $changes): void
    {
        $entity = strtolower(class_basename($model));

        Log::channel('audit')->info("{$entity}.{$action}", [
            'user_id' => Auth::guard('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}