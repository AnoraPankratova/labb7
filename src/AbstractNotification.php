<?php

namespace NotificationSystem;

abstract class AbstractNotification implements Notification
{
    protected string $status = 'pending';
    protected string $timestamp;

    public function __construct()
    {
        $this->timestamp = date('Y-m-d H:i:s');
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    protected function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getTimestamp(): string
    {
        return $this->timestamp;
    }

    abstract public function send(string $message): string;
    abstract public function getType(): string;
}