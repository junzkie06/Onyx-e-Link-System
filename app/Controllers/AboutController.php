<?php
// app/Controllers/AboutController.php

class AboutController {
    public function index() {
        include __DIR__ . '/../Views/includes/header.php';
        include __DIR__ . '/../Views/about.php';
        include __DIR__ . '/../Views/includes/footer.php';
    }
} 