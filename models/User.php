<?php
/**
 * Model User / Pegawai
 * Menerapkan prinsip OOP: Encapsulation (Enkapsulasi)
 */

class User {
    private ?int $id;
    private string $nama;
    private string $username;
    private string $password;
    private string $role;

    public function __construct(string $nama, string $username, string $password, string $role = 'Pegawai', ?int $id = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function setUsername(string $username): void {
        $this->username = $username;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function setRole(string $role): void {
        $this->role = $role;
    }
}
