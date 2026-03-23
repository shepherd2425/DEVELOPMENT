<?php
abstract class Person {
    protected string $name;
    protected string $phone;

    public function __construct(string $name, string $phone) {
        $this->name = $name;
        $this->phone = $phone;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getPhone(): string {
        return $this->phone;
    }

    abstract public function displayDetails(): string;
}
?>