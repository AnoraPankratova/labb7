<?php

namespace NotificationSystem;

class EmailNotification extends AbstractNotification
{
    public function send(string $message): string
    {
        $result = "Email отправлен с таким содержимым: {$message}";
        $this->setStatus('sent');
        return $result;
    }

    public function getType(): string
    {
        return 'Email';
    }
}
