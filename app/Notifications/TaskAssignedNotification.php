<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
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
            ->subject('Nova tarefa atribuida')
            ->greeting("Ola, {$notifiable->name}")
            ->line("A tarefa \"{$this->task->title}\" foi atribuida a voce.")
            ->line("Projeto: {$this->task->project->name}")
            ->action('Abrir painel', url('/admin/tasks/'.$this->task->id.'/edit'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => 'Nova tarefa atribuida',
            'message' => "Voce recebeu a tarefa {$this->task->title}.",
        ];
    }
}
