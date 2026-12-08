<?php

namespace App\Services\Sms;

interface SmsSender
{
    /** Send a text message to a phone number in E.164 format (+8801XXXXXXXXX). */
    public function send(string $phone, string $message): void;
}
