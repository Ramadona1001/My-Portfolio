<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Concerns\ManagesBlogPostRecord;
use App\Filament\Resources\Posts\PostResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use ManagesBlogPostRecord {
        afterCreate as persistBlogPostAfterCreate;
    }

    protected static string $resource = PostResource::class;

    private const DRAFT_SESSION_KEY = 'filament.post_create_draft';

    public function mount(): void
    {
        parent::mount();

        $draft = session()->get(self::DRAFT_SESSION_KEY);

        if (! is_array($draft) || $draft === []) {
            return;
        }

        $this->form->fill($draft);

        Notification::make()
            ->title(__('Draft restored'))
            ->body(__('Your unsaved post content was restored from the last session.'))
            ->success()
            ->send();
    }

    public function updated($property): void
    {
        if (! is_string($property) || ! str_starts_with($property, 'data.')) {
            return;
        }

        session()->put(self::DRAFT_SESSION_KEY, $this->form->getState());
    }

    protected function afterCreate(): void
    {
        $this->persistBlogPostAfterCreate();

        session()->forget(self::DRAFT_SESSION_KEY);
    }

    protected function getCancelFormAction(): \Filament\Actions\Action
    {
        return parent::getCancelFormAction()
            ->action(function (): void {
                session()->forget(self::DRAFT_SESSION_KEY);

                $this->cancel();
            });
    }
}