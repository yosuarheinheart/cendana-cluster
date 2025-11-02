<footer>
    <style>
        /* Footer Styling */
        footer {
            background-color: black;
            padding: 40px 20px;
            font-size: 14px;
            color: white;
            margin-top: 20px;
        }

        footer .footer-content {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: wrap;
            text-align: left;
        }

        footer .footer-column {
            margin: 10px;
            flex: 1;
            min-width: 200px;
        }

        footer .footer-column h3 {
            font-size: 1.5rem;
            color: white;
            margin-bottom: 15px;
        }

        footer .footer-column p {
            margin: 0;
            line-height: 1.6;
            color: #bbb;
        }

        footer .footer-column a {
            text-decoration: none;
            color: #1e90ff;
            transition: color 0.3s ease;
        }

        footer .footer-column a:hover {
            color: #FFD700;
            text-decoration: underline;
        }

        footer .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        footer .social-icons a {
            text-decoration: none;
            font-size: 1.2rem;
            color: #bbb;
            transition: color 0.3s ease;
        }

        footer .social-icons a:hover {
            color: #FFD700;
        }

        footer small {
            color: #888;
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            footer .footer-content {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            footer .footer-column {
                margin-bottom: 20px;
            }

            footer .social-icons {
                justify-content: center;
            }
        }
    </style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <div class="footer-content">
        <!-- Column 1: About -->
        <div class="footer-column">
            <h3>Thames Cluster</h3>
            <p><a href="#">About Us</a></p>
            <p><a href="#">Visit Us</a></p>
            <p><a href="#">Customer Help</a></p>
        </div>

        <!-- Column 2: Address -->
        <div class="footer-column">
            <h3>Our Address</h3>
            <p>Jalan Scientia Boulevard Gading,</p>
            <p>Curug Sangereng, Serpong,</p>
            <p>Kabupaten Tangerang, Banten 15810</p>
        </div>

        <!-- Column 3: Contact -->
        <div class="footer-column">
            <h3>Contact Us</h3>
            <p>Phone: (0411) 3652910</p>
            <p>Email: <a href="mailto:cs@cluster.ac.id">cs@cluster.ac.id</a></p>
            <p>WhatsApp: 088888888888</p>
        </div>

        <!-- Column 4: Social Media -->
        <div class="footer-column">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="https://facebook.com" target="_blank" aria-label="Facebook">
                    <i class="bi bi-facebook"></i> <!-- Replace with icon library if needed -->
                </a>
                <a href="https://twitter.com" target="_blank" aria-label="Twitter">
                    <i class="bi bi-twitter"></i>
                </a>
                <a href="https://instagram.com" target="_blank" aria-label="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn">
                    <i class="bi bi-linkedin"></i>
                </a>
            </div>
        </div>
    </div>

    <small>&copy; 2024 Thames Cluster. All Rights Reserved.</small>
</footer>

<!-- Link to Font Awesome for Social Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
