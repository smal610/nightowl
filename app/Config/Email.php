<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'alerts@nightowl.internal';
    public string $fromName   = 'NightOwl Systems';
    public string $protocol   = 'smtp';
    public string $SMTPHost   = 'sandbox.smtp.mailtrap.io'; 
    public string $SMTPUser   = '4dc7850d939e88'; 
    public string $SMTPPass   = 'a8329f515e6e8f';
    
    // Explicitly typed to handle networking operations cleanly
    public $SMTPPort          = 2525;
    public $SMTPTimeout       = 5;
    
    public bool $wordWrap     = true;
    public string $mailType   = 'html'; 
    public string $charset    = 'UTF-8';
    public bool $validate     = false;
    public int $priority      = 3;
    public string $CRLF       = "\r\n";
    public string $newline    = "\r\n";
    public bool $BOM          = false;
}