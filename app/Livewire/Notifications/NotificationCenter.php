<?php

namespace App\Livewire\Notifications;

use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Notifications')]
class NotificationCenter extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function markRead(string $id): void
    {
        auth()->user()->notifications()->whereKey($id)->update(['read_at' => now()]);
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        session()->flash('toast_success', 'All notifications marked as read.');
    }

    public function deleteNotification(string $id): void
    {
        auth()->user()->notifications()->whereKey($id)->delete();
    }

    public function render()
    {
        return view('livewire.notifications.notification-center', [
            'notifications' => auth()->user()->notifications()->latest()->paginate(15),
        ]);
    }
}
