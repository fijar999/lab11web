<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aplikasi Modular PHP</title>

    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #173f75; color: white; padding: 20px; }
        .layout { display: flex; min-height: 75vh; }
        nav { width: 200px; background: #e1e8f0; padding: 20px; }
        nav a {
            display: block; padding: 12px; margin-bottom: 8px;
            background: white; color: #173f75; text-decoration: none;
        }
        main { flex: 1; padding: 25px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: left; }
        th { background: #173f75; color: white; }
        input, textarea, select {
            padding: 8px; margin: 5px 0 12px; width: 100%; box-sizing: border-box;
        }
        button {
            background: #173f75; color: white; padding: 10px 18px;
            border: none; cursor: pointer;
        }
        .inline-form { display: inline; margin: 0; }
        .inline-form button {
            background: none; color: #b00020; padding: 0;
            text-decoration: underline; font-size: inherit;
        }
        .alert { padding: 10px 14px; background: #fff3cd; border: 1px solid #e6d28a; }
        .alert:empty { display: none; }
        footer { background: #173f75; color: white; text-align: center; padding: 15px; }
    </style>
</head>

<body>

<header>
    <h1>Aplikasi Modular PHP</h1>
    <p>Pengelolaan Data Artikel</p>
</header>

<div class="layout">

<?php include __DIR__ . "/sidebar.php"; ?>

<main>
