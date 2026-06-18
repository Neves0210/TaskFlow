<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDueSoonNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tarefa proxima do vencimento')
            ->greeting("Ola, {$notifiable->name}")
            ->line("A tarefa \"{$this->task->title}\" vence em breve.")
            ->line('Data limite: '.$this->task->due_date?->format('d/m/Y'))
            ->action('Abrir painel', url('/admin/tasks/'.$this->task->id.'/edit'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => 'Tarefa proxima do vencimento',
            'message' => "A tarefa {$this->task->title} vence em breve.",
        ];
    }
}
