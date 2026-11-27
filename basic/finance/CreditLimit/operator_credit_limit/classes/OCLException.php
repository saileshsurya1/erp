<?php

class OCLException extends Exception
{
    private $userMessage;

    public function __construct($userMessage, $developerMessage)
    {
        $this->userMessage = $userMessage;
        parent::__construct($developerMessage);
    }

    public function getUserMessage()
    {
        return $this->userMessage;
    }
}
