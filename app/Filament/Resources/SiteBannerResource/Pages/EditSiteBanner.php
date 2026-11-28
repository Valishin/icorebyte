<?php

namespace App\Filament\Resources\SiteBannerResource\Pages;

use App\Filament\Resources\SiteBannerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditSiteBanner extends EditRecord
{
    protected static string $resource = SiteBannerResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Si se marcó "eliminar imagen" y no se subió una nueva, ponemos null
        if (empty($data['image'])) {
            $deleteFlag = $this->getMountedFormComponentActions();
            // Accedemos al estado del toggle _delete_image directamente del form
            $formState = $this->form->getRawState();
            if (!empty($formState['_delete_image'])) {
                if ($this->record->image) {
                    Storage::disk('public')->delete($this->record->image);
                }
                $data['image'] = null;
            } else {
                // No se subió nada nuevo → mantener imagen existente
                unset($data['image']);
            }
        }

        return $data;
    }
}
