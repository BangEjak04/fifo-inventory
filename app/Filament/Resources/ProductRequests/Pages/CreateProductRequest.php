<?php

namespace App\Filament\Resources\ProductRequests\Pages;

use App\Filament\Resources\ProductRequests\ProductRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductRequest extends CreateRecord
{
    protected static string $resource = ProductRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['request_number'] = 'REQ-'.now()->format('YmdHis');

        $data['user_id'] = auth()->id();

        return parent::mutateFormDataBeforeCreate($data);
    }
}
