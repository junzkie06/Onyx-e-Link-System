<?php
// app/Controllers/ContactController.php

class ContactController {
    public function index() {
        include __DIR__ . '/../Views/includes/header.php';
        include __DIR__ . '/../Views/contact.php';
        include __DIR__ . '/../Views/includes/footer.php';
    }
} 