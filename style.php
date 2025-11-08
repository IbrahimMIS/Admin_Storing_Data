<?php header("Content-type: text/css"); ?>

body {
    background-color: #f8f9fa;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    margin-top: 50px;
    width: 100%;
    max-width: 800px;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

h3 {
    margin-bottom: 30px;
    text-align: center;
}

.table th, .table td {
    text-align: center;
    vertical-align: middle;
}

.btn {
    min-width: 120px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

.btn-secondary:hover {
    background-color: #6c757d;
    border-color: #5c636a;
}

.btn-warning:hover {
    background-color: #ffc107;
    border-color: #ffca2c;
}

.btn-danger:hover {
    background-color: #dc3545;
    border-color: #c82333;
}

.text-center a {
    margin: 5px;
    text-decoration: none;
}
