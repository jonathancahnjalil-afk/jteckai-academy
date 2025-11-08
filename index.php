<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JTeckAI Academy - Student Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --light: #f8fafc;
            --dark: #1e293b;
            --success: #10b981;
            --error: #ef4444;
            --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        .waves {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 20vh;
            min-height: 100px;
            max-height: 200px;
            z-index: -1;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background-repeat: repeat-x;
            background-position: 0 bottom;
            transform-origin: center bottom;
        }

        .wave1 {
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="%232563eb" opacity="0.1"/></svg>');
            animation: wave 18s linear infinite;
        }

        .wave2 {
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="%232563eb" opacity="0.15"/></svg>');
            animation: wave 15s linear infinite;
            opacity: 0.5;
        }

        .wave3 {
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="%232563eb" opacity="0.1"/></svg>');
            animation: wave 20s linear infinite;
            opacity: 0.3;
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            50% { transform: translateX(-25%); }
            100% { transform: translateX(-50%); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        header {
            text-align: center;
            padding: 50px 30px;
            background: var(--gradient);
            color: white;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
            animation: fadeIn 1s ease-out;
        }

        header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
        }

        .logo {
            font-family: 'Outfit', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 15px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            position: relative;
            display: inline-block;
            letter-spacing: -1px;
        }

        .logo::after {
            content: "🚀";
            position: absolute;
            top: -15px;
            right: -50px;
            font-size: 2.8rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .tagline {
            font-size: 1.4rem;
            opacity: 0.95;
            margin-bottom: 20px;
            font-weight: 400;
        }

        .accent-text {
            color: var(--accent);
            font-weight: 700;
        }

        .content-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            animation: slideUp 1s ease-out;
        }

        .info-section, .form-section {
            flex: 1;
            min-width: 350px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .info-section:hover, .form-section:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        h2 {
            color: var(--primary);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--secondary);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            position: relative;
            letter-spacing: -0.5px;
            font-size: 1.8rem;
        }

        h2::after {
            content: "";
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--accent);
        }

        h3 {
            color: var(--secondary);
            margin: 25px 0 20px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            letter-spacing: -0.3px;
            font-size: 1.3rem;
        }

        .feature-list {
            list-style-type: none;
            margin: 20px 0;
        }

        .feature-list li {
            padding: 12px 0;
            position: relative;
            padding-left: 40px;
            transition: transform 0.2s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .feature-list li:hover {
            transform: translateX(10px);
        }

        .feature-list li:before {
            content: "✅";
            position: absolute;
            left: 0;
            font-size: 1.2rem;
        }

        .pricing {
            background: var(--gradient);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
        }

        .pricing::before {
            content: "";
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .price {
            font-size: 3rem;
            font-weight: 800;
            margin: 15px 0;
            font-family: 'Outfit', sans-serif;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .instructors {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 25px;
        }

        .instructor {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .instructor:hover {
            transform: translateX(10px);
            background: #f1f5f9;
        }

        .instructor-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            flex-shrink: 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.1rem;
        }

        input, select {
            width: 100%;
            padding: 16px 20px 16px 55px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background: #f8fafc;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            background: white;
        }

        .required:after {
            content: " *";
            color: var(--accent);
        }

        .payment-options {
            margin: 20px 0;
        }

        .payment-option {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            border-left: 5px solid var(--primary);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-option:hover {
            transform: translateX(10px);
            background: #f1f5f9;
        }

        .payment-option input[type="radio"] {
            width: auto;
            margin-right: 10px;
        }

        .payment-name {
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }

        .upload-area {
            border: 3px dashed #cbd5e1;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin-top: 15px;
            transition: all 0.3s;
            cursor: pointer;
            background: #f8fafc;
        }

        .upload-area:hover {
            border-color: var(--primary);
            background-color: #f0f9ff;
        }

        .upload-area.active {
            border-color: var(--success);
            background-color: #f0fdf4;
        }

        .upload-icon {
            font-size: 3rem;
            color: #94a3b8;
            margin-bottom: 15px;
        }

        .submit-btn {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 20px 40px;
            font-size: 1.2rem;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
            font-weight: 700;
            transition: all 0.3s;
            margin-top: 20px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }

        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            padding: 30px;
            color: #64748b;
            font-size: 1rem;
            border-top: 2px solid #e2e8f0;
        }

        .contact-info {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateY(-5px);
        }

        .badge {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 5px 15px;
            border-radius: 25px;
            font-size: 0.9rem;
            margin-left: 10px;
            vertical-align: middle;
            font-weight: 600;
        }

        .alert {
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            border-left: 5px solid;
            animation: slideIn 0.5s ease;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left-color: var(--success);
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border-left-color: var(--error);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
            }
            
            .info-section, .form-section {
                width: 100%;
            }
            
            .logo {
                font-size: 2.5rem;
            }
            
            .logo::after {
                font-size: 2rem;
                top: -10px;
                right: -35px;
            }
            
            .instructor {
                flex-direction: column;
                text-align: center;
            }
            
            .contact-info {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .contact-item {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Wave Animation Background -->
    <div class="waves">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
    </div>

    <div class="container">
        <header>
            <div class="logo">JTeckAI Academy</div>
            <div class="tagline">Master YouTube Automation with AI 🤖</div>
            <p>Transform Your Content Creation Workflow & <span class="accent-text">10X Your Revenue</span></p>
        </header>

        <div class="content-wrapper">
            <div class="info-section">
                <h2><i class="fas fa-graduation-cap"></i> About JTeckAI Academy</h2>
                <p>JTeckAI Academy is the premier online education platform for mastering YouTube automation. We teach you how to leverage AI tools to create, manage, and grow successful YouTube channels with minimal manual effort.</p>

                <h3><i class="fas fa-rocket"></i> What You'll Learn</h3>
                <ul class="feature-list">
                    <li>YouTube Automation Fundamentals & Strategies</li>
                    <li>AI-Powered Content Creation & Curation</li>
                    <li>Automated Video Editing & Production</li>
                    <li>Channel Growth & Monetization Techniques</li>
                    <li>SEO Optimization for YouTube</li>
                    <li>Community Management & Engagement</li>
                    <li>Analytics & Performance Tracking</li>
                </ul>

                <h3><i class="fas fa-calendar-alt"></i> Batch Information</h3>
                <ul class="feature-list">
                    <li>Duration: 12 Weeks Intensive Program, 2 classes per week</li>
                    <li>Format: Live Sessions + Recorded Content</li>
                    <li>Support: 24/7 Access to Mentors & Community</li>
                    <li>Certification: JTeckAI Certified YouTube Automation Specialist</li>
                    <li>Bonus: Lifetime access to course updates</li>
                </ul>

                <div class="pricing">
                    <h3 style="color: white; border: none; margin-bottom: 15px;"><i class="fas fa-tag"></i> Special Batch Pricing</h3>
                    <div class="price">Rs. 15,000/Student</div>
                    <p>Limited Time Offer - Enroll Now! <span class="badge">HOT DEAL 🔥</span></p>
                </div>

                <h3><i class="fas fa-chalkboard-teacher"></i> Instructor Information</h3>
                <div class="instructors">
                    <div class="instructor">
                        <div class="instructor-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <p><strong>Zain Ali</strong> - Lead Instructor</p>
                            <p>Expert in YouTube automation strategies with 4+ years of experience helping creators build profitable channels.</p>
                            <p style="margin-top: 12px;"><i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +92 304 4696388</p>
                        </div>
                    </div>
                    <div class="instructor">
                        <div class="instructor-avatar">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <p><strong>M Jalil Sial</strong> - Technical Instructor</p>
                            <p>Specialist in AI tools and automation workflows with a focus on technical implementation.</p>
                            <p style="margin-top: 12px;"><i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +92 304 7591939</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2><i class="fas fa-user-plus"></i> Student Registration</h2>
                <p>Join our next batch of YouTube automation experts! International students welcome 🌍</p>

                <?php
                // Display success or error messages
                if (isset($_GET['success'])) {
                    echo '<div class="alert alert-success">';
                    echo '<i class="fas fa-check-circle"></i> ' . htmlspecialchars($_GET['success']);
                    echo '</div>';
                    
                    // Clear form data after successful submission
                    echo '<script>document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById("registrationForm").reset();
                        document.getElementById("uploadArea").innerHTML = \'<div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div><div>Click to upload or drag and drop</div><div style="font-size: 0.9rem; margin-top: 8px;">PNG, JPG, PDF up to 5MB</div>\';
                        document.getElementById("uploadArea").classList.remove("active");
                    });</script>';
                }
                if (isset($_GET['error'])) {
                    echo '<div class="alert alert-error">';
                    echo '<i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($_GET['error']);
                    echo '</div>';
                }
                ?>

                <form action="process_registration.php" method="POST" enctype="multipart/form-data" id="registrationForm">
                    <div class="form-group">
                        <label for="fullName" class="required">Full Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" 
                                   value="<?php echo isset($_SESSION['form_data']['fullName']) ? htmlspecialchars($_SESSION['form_data']['fullName']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="whatsapp" class="required">WhatsApp Number with Country Code</label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text" id="whatsapp" name="whatsapp" placeholder="+923047591939" 
                                   value="<?php echo isset($_SESSION['form_data']['whatsapp']) ? htmlspecialchars($_SESSION['form_data']['whatsapp']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="country" class="required">Country</label>
                        <div class="input-with-icon">
                            <i class="fas fa-globe input-icon"></i>
                            <select id="country" name="country" required>
                                <option value="">Select your country</option>
                                <option value="United States" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'United States') ? 'selected' : ''; ?>>United States 🇺🇸</option>
                                <option value="United Kingdom" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom 🇬🇧</option>
                                <option value="Canada" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'Canada') ? 'selected' : ''; ?>>Canada 🇨🇦</option>
                                <option value="Australia" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'Australia') ? 'selected' : ''; ?>>Australia 🇦🇺</option>
                                <option value="India" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'India') ? 'selected' : ''; ?>>India 🇮🇳</option>
                                <option value="Pakistan" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'Pakistan') ? 'selected' : ''; ?>>Pakistan 🇵🇰</option>
                                <option value="UAE" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'UAE') ? 'selected' : ''; ?>>United Arab Emirates 🇦🇪</option>
                                <option value="Other" <?php echo (isset($_SESSION['form_data']['country']) && $_SESSION['form_data']['country'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="required">Email</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" placeholder="your.email@example.com" 
                                   value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="required">Payment Method</label>
                        <div class="payment-options">
                            <div class="payment-option">
                                <input type="radio" id="easypaisa" name="payment_method" value="EasyPaisa" 
                                       <?php echo (isset($_SESSION['form_data']['payment_method']) && $_SESSION['form_data']['payment_method'] == 'EasyPaisa') ? 'checked' : ''; ?> required>
                                <label for="easypaisa" style="display: inline; margin: 0;">
                                    <div class="payment-name"><i class="fas fa-mobile-alt"></i> EasyPaisa</div>
                                    <div>Muhammad Jalil - 03047591939</div>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="bank" name="payment_method" value="Bank Transfer (UBL)" 
                                       <?php echo (isset($_SESSION['form_data']['payment_method']) && $_SESSION['form_data']['payment_method'] == 'Bank Transfer (UBL)') ? 'checked' : ''; ?>>
                                <label for="bank" style="display: inline; margin: 0;">
                                    <div class="payment-name"><i class="fas fa-university"></i> Bank Transfer (UBL)</div>
                                    <div>A/C: 0392312425654</div>
                                    <div>IBAN: PK76UNIL0109000312425654</div>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="crypto" name="payment_method" value="Cryptocurrency (Binance)" 
                                       <?php echo (isset($_SESSION['form_data']['payment_method']) && $_SESSION['form_data']['payment_method'] == 'Cryptocurrency (Binance)') ? 'checked' : ''; ?>>
                                <label for="crypto" style="display: inline; margin: 0;">
                                    <div class="payment-name"><i class="fab fa-bitcoin"></i> Cryptocurrency (Binance)</div>
                                    <div>Binance Pay ID: 03047591939</div>
                                    <div>Supported: USDT, BUSD, BTC, ETH</div>
                                    <div style="font-size: 0.9rem; color: #64748b; margin-top: 8px;">Contact for other cryptocurrencies</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="paymentProof" class="required">Upload Payment Proof</label>
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <div>Click to upload or drag and drop</div>
                            <div style="font-size: 0.9rem; margin-top: 8px;">PNG, JPG, PDF up to 5MB</div>
                            <input type="file" id="paymentProof" name="paymentProof" style="display: none;" accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Registration
                    </button>
                </form>

                <p style="margin-top: 20px; font-size: 0.9rem; color: #64748b; text-align: center;">
                    <i class="fas fa-shield-alt"></i> Your information is secure and will never be shared with third parties.
                </p>
            </div>
        </div>

        <footer>
            <p>© 2024 JTeckAI YouTube Automation Academy. All rights reserved.</p>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>jallisial77@gmail.com</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-globe"></i>
                    <span>https://jteckai.gt.tc</span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-youtube"></i>
                    <span>YouTube: JTeckAI Academy</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+92 304 7591939 (M Jalil Sial)</span>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Handle file upload area click
        document.getElementById('uploadArea').addEventListener('click', function() {
            document.getElementById('paymentProof').click();
        });

        // Handle file selection display
        document.getElementById('paymentProof').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'No file selected';
            const uploadArea = document.getElementById('uploadArea');
            
            uploadArea.innerHTML = `
                <div class="upload-icon"><i class="fas fa-check-circle" style="color: var(--success);"></i></div>
                <div><strong>${fileName}</strong></div>
                <div style="font-size: 0.9rem; margin-top: 8px; color: var(--success);">File selected successfully!</div>
                <div style="font-size: 0.8rem; margin-top: 5px;">Click to change file</div>
            `;
            uploadArea.classList.add('active');
        });

        // Enhanced form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const requiredFields = document.querySelectorAll('input[required], select[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = 'var(--error)';
                    field.style.backgroundColor = '#fef2f2';
                } else {
                    field.style.borderColor = '';
                    field.style.backgroundColor = '';
                }
            });

            // Check if at least one payment method is selected
            const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
            let paymentSelected = false;
            
            paymentMethods.forEach(method => {
                if (method.checked) {
                    paymentSelected = true;
                }
            });

            if (!paymentSelected) {
                valid = false;
                alert('Please select a payment method.');
            }

            // Check file upload
            const fileInput = document.getElementById('paymentProof');
            if (!fileInput.files[0]) {
                valid = false;
                document.getElementById('uploadArea').style.borderColor = 'var(--error)';
                alert('Please upload payment proof.');
            }

            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
            }
        });

        // Add real-time validation
        document.querySelectorAll('input, select').forEach(field => {
            field.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.style.borderColor = 'var(--success)';
                    this.style.backgroundColor = '#f0fdf4';
                } else {
                    this.style.borderColor = '';
                    this.style.backgroundColor = '';
                }
            });
        });

        // Clear form if coming from success redirect
        if (window.location.search.includes('success=')) {
            // Remove success parameter from URL without reloading
            const url = new URL(window.location);
            url.searchParams.delete('success');
            window.history.replaceState({}, '', url);
        }
    </script>
</body>
</html>