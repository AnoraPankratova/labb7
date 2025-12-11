<?php

namespace NotificationSystem;

class SMSNotification extends AbstractNotification
{
    public function send(string $message): string
    {
        $result = "SMS отправлен с таким содержимым: {$message}";
        $this->setStatus('sent');
        return $result;
    }

    public function getType(): string
    {
        return 'SMS';
    }
}
