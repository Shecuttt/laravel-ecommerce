<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Actions\ChangeOrderStatus;
use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use DomainException;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    /**
     * @param  Order  $record
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            app(ChangeOrderStatus::class)->handle($record, OrderStatus::from($data['status']));
        } catch (DomainException $e) {
            throw ValidationException::withMessages(['data.status' => $e->getMessage()]);
        }

        $record->update(Arr::except($data, 'status'));

        return $record;
    }
}
