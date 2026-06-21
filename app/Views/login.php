<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory CV Souvenir</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-color: #0b1437;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cpath d='M 15 60 Q 35 40 60 55 T 110 50 Q 120 65 110 80 T 60 75 Q 35 90 15 60 Z' fill='none' stroke='%2338bdf8' stroke-width='0.6' stroke-opacity='0.08'/%3E%3Cpath d='M 25 60 Q 38 50 60 58 T 95 55 Q 100 60 95 68 T 60 62 Q 38 70 25 60 Z' fill='none' stroke='%2338bdf8' stroke-width='0.6' stroke-opacity='0.08'/%3E%3Cpath d='M 75 110 Q 90 95 110 105 T 145 100 Q 150 110 145 120 T 110 115 Q 90 125 75 110 Z' fill='none' stroke='%2338bdf8' stroke-width='0.6' stroke-opacity='0.08'/%3E%3Cpath d='M 15 15 Q 30 -5 50 5 T 90 0 Q 100 10 90 20 T 50 15 Q 30 25 15 15 Z' fill='none' stroke='%2338bdf8' stroke-width='0.6' stroke-opacity='0.08'/%3E%3C/svg%3E");
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .cloud-container {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }

        .login-wrapper {
            animation: cardFloat 6s infinite ease-in-out alternate;
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 420px;
            padding: 10px;
        }

        .floating-cloud {
            position: absolute;
            width: 280px;
            height: auto;
            pointer-events: auto;
            cursor: pointer;
            filter: drop-shadow(0 10px 25px rgba(11, 20, 55, 0.4));
            transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), opacity 0.5s ease, filter 0.5s ease;
        }

        .floating-cloud path {
            stroke: #ffffff;
            stroke-width: 1.2px;
            stroke-linejoin: round;
        }

        .floating-cloud:hover {
            transform: scale(1.15) !important;
            opacity: 1 !important;
            filter: drop-shadow(0 15px 35px rgba(0, 176, 240, 0.5));
        }

        .cloud-1 {
            top: 3%;
            left: -10%;
            width: 420px;
            animation: floatSlow1 14s infinite ease-in-out;
        }

        .cloud-2 {
            bottom: 5%;
            right: -10%;
            width: 460px;
            animation: floatSlow2 17s infinite ease-in-out;
        }

        .cloud-3 {
            top: 12%;
            right: 4%;
            width: 320px;
            animation: floatSlow3 12s infinite ease-in-out;
            opacity: 0.85;
        }

        .cloud-4 {
            bottom: 5%;
            left: 8%;
            width: 350px;
            animation: floatSlow1 15s infinite ease-in-out;
            opacity: 0.9;
        }

        .cloud-5 {
            top: 38%;
            left: -8%;
            width: 330px;
            animation: floatSlow2 16s infinite ease-in-out;
            opacity: 0.8;
        }

        .cloud-6 {
            top: 42%;
            right: -8%;
            width: 360px;
            animation: floatSlow3 14s infinite ease-in-out;
            opacity: 0.85;
        }

        .cloud-7 {
            top: -2%;
            left: 35%;
            width: 260px;
            animation: floatSlow2 11s infinite ease-in-out;
            opacity: 0.7;
        }

        .cloud-8 {
            bottom: -8%;
            left: 40%;
            width: 280px;
            animation: floatSlow3 13s infinite ease-in-out;
            opacity: 0.75;
        }

        .cloud-9 {
            top: 22%;
            left: 20%;
            width: 260px;
            animation: floatSlow3 11s infinite ease-in-out;
            opacity: 0.65;
        }

        .cloud-10 {
            top: 55%;
            right: 22%;
            width: 270px;
            animation: floatSlow1 13s infinite ease-in-out;
            opacity: 0.68;
        }

        .cloud-11 {
            top: 72%;
            left: 5%;
            width: 320px;
            animation: floatSlow2 15s infinite ease-in-out;
            opacity: 0.75;
        }

        .cloud-12 {
            top: -6%;
            right: 30%;
            width: 290px;
            animation: floatSlow1 15s infinite ease-in-out;
            opacity: 0.7;
        }

        .login-card {
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(11, 20, 55, 0.25), 0 0 0 1px rgba(2, 132, 199, 0.1);
            backdrop-filter: blur(10px);
            animation: fadeIn .6s ease-in-out;
            position: relative;
            overflow: hidden;
            border-top: 6px solid #0284c7;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .login-card:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 45px rgba(11, 20, 55, 0.35), 0 0 0 2px rgba(2, 132, 199, 0.15);
        }

        .logo {
            width: 90px;
            height: auto;
            margin-bottom: 15px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .login-title {
            color: #0b1437;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .login-subtitle {
            color: #0284c7;
            font-weight: 600;
            margin-bottom: 25px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #7dd3fc;
            background-color: #f8fafc;
        }

        .form-control:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 .2rem rgba(2, 132, 199, 0.2);
            background-color: #fff;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #0369a1;
            cursor: pointer;
            padding: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: color 0.2s ease-in-out;
        }

        .password-toggle:hover {
            color: #0284c7;
        }

        .password-container .form-control {
            padding-right: 45px;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            color: white;
            transition: .3s;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0369a1 0%, #0c4a6e 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(2, 132, 199, 0.5);
        }

        .copyright {
            margin-top: 25px;
            font-size: 13px;
            color: #0369a1;
            opacity: 0.8;
        }

        @keyframes cardFloat {
            0% { transform: translateY(0); }
            100% { transform: translateY(-10px); }
        }

        @keyframes floatSlow1 {
            0% { transform: translate(0, 0) scale(1) rotate(0deg); }
            50% { transform: translate(30px, -15px) scale(1.04) rotate(3deg); }
            100% { transform: translate(0, 0) scale(1) rotate(0deg); }
        }

        @keyframes floatSlow2 {
            0% { transform: translate(0, 0) scale(1.08) rotate(0deg); }
            50% { transform: translate(-35px, 20px) scale(1) rotate(-4deg); }
            100% { transform: translate(0, 0) scale(1.08) rotate(0deg); }
        }

        @keyframes floatSlow3 {
            0% { transform: translate(0, 0) scale(0.92) rotate(0deg); }
            50% { transform: translate(20px, 20px) scale(0.97) rotate(4deg); }
            100% { transform: translate(0, 0) scale(0.92) rotate(0deg); }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<!-- Background Floating Batik Clouds -->
<div class="cloud-container">
    <div class="floating-cloud cloud-1">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-2">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-3">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-4">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-5">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-6">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-7">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-8">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-9">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 Q95,125 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-10">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-11">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    <div class="floating-cloud cloud-12">
        <svg viewBox="0 0 320 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20,100 C30,70 70,60 100,80 C130,50 190,50 220,90 C250,70 290,80 300,110 C310,130 290,160 250,150 C210,170 110,170 70,140 C40,150 20,130 20,100 Z" fill="url(#cloudGrad1)" />
            <path d="M50,95 C70,75 110,65 130,90 C150,65 200,65 220,100 C240,85 270,90 280,110 C290,125 270,145 240,135 C200,155 120,155 85,125 C65,135 50,120 50,95 Z" fill="url(#cloudGrad2)" />
            <path d="M80,100 C95,85 130,80 145,100 C160,80 190,85 205,105 C220,95 240,100 245,115 C250,125 235,135 215,125 C185,140 135,140 110,120 C95,125 80,115 80,100 Z" fill="url(#cloudGrad3)" />
            <path d="M110,105 C120,95 145,95 155,108 C165,95 185,98 190,110 C195,118 185,125 175,118 C155,128 135,125 125,115 Q110,115 110,105 Z" fill="url(#cloudGrad4)" />
        </svg>
    </div>
    
    <!-- Shared Gradients -->
    <svg style="width:0; height:0; position:absolute;">
        <defs>
            <linearGradient id="cloudGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#e0f2fe" stop-opacity="0.85"/>
                <stop offset="100%" stop-color="#7dd3fc" stop-opacity="0.9"/>
            </linearGradient>
            <linearGradient id="cloudGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.9"/>
                <stop offset="100%" stop-color="#0284c7" stop-opacity="0.95"/>
            </linearGradient>
            <linearGradient id="cloudGrad3" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0369a1" stop-opacity="0.95"/>
                <stop offset="100%" stop-color="#0c4a6e" stop-opacity="0.98"/>
            </linearGradient>
            <linearGradient id="cloudGrad4" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0f172a" stop-opacity="1"/>
                <stop offset="100%" stop-color="#1e293b" stop-opacity="1"/>
            </linearGradient>
        </defs>
    </svg>
</div>

<div class="login-wrapper">
    <div class="login-card">

        <div class="text-center">
            <img src="<?= base_url('assets/images/Logo 1.jpg') ?>" 
                 alt="Logo CV Souvenir"
                 class="logo">

            <h2 class="login-title">System Inventory</h2>
            <div class="login-subtitle">
                CV Souvenir Indonesia
            </div>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/process') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Username
                </label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan Username"
                       required
                       autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Password
                </label>
                <div class="password-container">
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Masukkan Password"
                           required>
                    <button type="button" id="togglePassword" class="password-toggle" tabindex="-1" aria-label="Tampilkan atau sembunyikan password">
                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>

        <div class="text-center copyright">
            © <?= date('Y') ?> CV Souvenir Indonesia
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        }
    });
</script>

</body>
</html>