<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Luxe Tech</title>
    <style>
        /* Base Styles: Dark, Futuristic Theme */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            color: #e2e8f0; /* Light gray text */
            padding: 40px 20px;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Container */
        .container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98));
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Heading */
        h1 {
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 44px;
            font-weight: 900;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
            text-align: center;
        }

        /* Section Title */
        h2 {
            font-size: 30px;
            font-weight: 700;
            color: #a5b4fc;
            border-bottom: 2px solid #334155;
            padding-bottom: 8px;
            margin: 40px 0 20px 0;
            text-align: center;
        }
        
        /* Paragraph Styles */
        p {
            line-height: 1.8;
            color: #94a3b8;
            font-size: 16px;
            margin-bottom: 20px;
            text-align: justify;
        }

        strong {
            color: #e2e8f0;
        }

        /* Mission/Vision Section Styling */
        .mission-vision {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
        }
        .vision-card {
            background: rgba(30, 41, 59, 0.7);
            padding: 25px;
            border-radius: 15px;
            flex: 1;
            border-left: 5px solid #60a5fa;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        .vision-card h3 {
            font-size: 20px;
            color: #60a5fa;
            margin-top: 0;
            margin-bottom: 10px;
            font-weight: 600;
        }

        /* Team Section - Grid Layout */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .team-member {
            background: #1f2937;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #334155;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(167, 139, 250, 0.2);
        }
        .member-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #a78bfa, #ec4899);
            border-radius: 50%;
            margin: 0 auto 15px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            border: 3px solid #60a5fa;
        }
        .team-member h3 {
            margin: 5px 0 0;
            color: #fff;
            font-size: 18px;
        }
        .team-member p {
            font-size: 14px;
            color: #94a3b8;
            margin: 5px 0 0;
            line-height: 1.4;
        }
        
        /* Back Button Styling */
        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #a78bfa;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            h1 {
                font-size: 34px;
            }
            h2 {
                font-size: 24px;
            }
            .mission-vision {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="home.php" class="back-link">← Back to Store Home</a>

        <h1>Unveiling Luxe Tech: Our Journey</h1>

        <div class="mission-vision">
            <div class="vision-card">
                <h3>Our Mission</h3>
                <p>To curate and deliver the future of technology directly to your hands. We believe in quality, innovation, and providing seamless access to devices that define the next generation of digital experience. We strive to be the platform where premium meets possibility.</p>
            </div>
            <div class="vision-card">
                <h3>Our Vision</h3>
                <p>To become the leading digital marketplace renowned globally for its uncompromising selection of luxury electronics, personalized customer service, and dedication to pushing the boundaries of what is technologically achievable. The future starts here.</p>
            </div>
        </div>

        <h2>The Luxe Tech Story</h2>
        <p>Luxe Tech was founded in 2025 by a small team of tech enthusiasts who were frustrated by the mass-market compromises in quality and design. We set out to create a distinct space where technology wasn't just functional, but an **art form**. From our humble beginnings focusing solely on high-end custom laptops, we rapidly expanded our catalog to include mobile devices, audio equipment, and smart home solutions—all unified by a single principle: **excellence is non-negotiable**.</p>
        <p>Today, Luxe Tech isn't just a store; it's a statement. It represents a commitment to premium craftsmanship and a community of customers who demand the best.</p>

        <h2>Our Core Values</h2>
        <ul>
            <li style="color:#60a5fa; margin-bottom: 10px;"><strong>Innovation:</strong> Constantly seeking the newest and most disruptive technologies.</li>
            <li style="color:#a78bfa; margin-bottom: 10px;"><strong>Integrity:</strong> Ensuring transparent and honest transactions with every customer.</li>
            <li style="color:#ec4899; margin-bottom: 10px;"><strong>Exclusivity:</strong> Offering a curated selection that stands apart from the conventional market.</li>
            <li style="color:#4ade80;"><strong>Experience:</strong> Providing a shopping journey that is as refined as the products we sell.</li>
        </ul>

        <h2>Meet the Architects</h2>
        <div class="team-grid">
            <div class="team-member">
                <div class="member-avatar">A</div>
                <h3>Darshan Sureliya</h3>
                <p>Founder & CEO</p>
                <p>Visionary leader guiding the future of Luxe Tech.</p>
            </div>
            <div class="team-member">
                <div class="member-avatar">B</div>
                <h3>Ram Mokariya</h3>
                <p>Chief Technology Officer</p>
                <p>The engineering mind behind our product vetting process.</p>
            </div>
            <div class="team-member">
                <div class="member-avatar">C</div>
                <h3>Modi Saheb</h3>
                <p>Head of Curation & Design</p>
                <p>Ensures every product meets our aesthetic standards.</p>
            </div>
        </div>
    </div>
    
    <footer style="margin-top:40px;text-align:center;color:#94a3b8;font-size:14px; width: 100%;">
        &copy; 2025 Luxe Tech. Defining the future of digital luxury.
    </footer>
</body>
</html>
