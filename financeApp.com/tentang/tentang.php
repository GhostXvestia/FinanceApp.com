<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About and Privacy Policy - Personal Finance</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            transition: background-color 0.3s;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white rounded-lg shadow-lg p-8 w-11/12 md:w-1/2 animated">
    <!-- Tentang Personal Finance -->
    <h1 class="text-2xl font-bold text-center mb-4">About Personal Finance</h1>
    <p class="text-gray-700 mb-4">
        Personal finance is the process of managing your money, including saving, investing, and budgeting. 
        It involves planning your financial future and making informed decisions about how to allocate your resources effectively.
    </p>
    <p class="text-gray-700 mb-4">
        Proper personal finance management can help you achieve your financial goals, reduce stress, 
        and improve your overall quality of life. It includes understanding your income, expenses, and 
        how to save for emergencies, retirement, and other long-term objectives.
    </p>
    <p class="text-gray-700 mb-4">
        In summary, mastering personal finance allows individuals to take control of their financial well-being 
        and secure a prosperous future.
    </p>

    <!-- Privacy Policy -->
    <h1 class="text-2xl font-bold text-center mb-4">Privacy Policy</h1>
    <p class="text-gray-700 mb-4">
        This Privacy Policy explains how Personal Finance ("we," "our," or "us") collects, uses, and protects your personal information when you use our website or mobile application (the "Service").
    </p>
    
    <h2 class="text-xl font-semibold mb-2">1. Information We Collect</h2>
    <p class="text-gray-700 mb-4">
        We collect the following types of information: personal details (name, email), transaction data (amount, category, date), and usage data (IP address, browser).
    </p>

    <h2 class="text-xl font-semibold mb-2">2. How We Use Your Information</h2>
    <p class="text-gray-700 mb-4">
        We use your information to operate and improve the Service, manage your account, and communicate updates. Your data may also be used for legal purposes.
    </p>

    <h2 class="text-xl font-semibold mb-2">3. Sharing Your Information</h2>
    <p class="text-gray-700 mb-4">
        We do not share your information except with your consent, for legal reasons, or to protect our rights.
    </p>

    <h2 class="text-xl font-semibold mb-2">4. Data Security</h2>
    <p class="text-gray-700 mb-4">
        We protect your data using industry-standard measures but cannot guarantee complete security.
    </p>

    <h2 class="text-xl font-semibold mb-2">5. Your Rights</h2>
    <p class="text-gray-700 mb-4">
        You may have rights to access, correct, delete, or object to our processing of your data.
    </p>

    <h2 class="text-xl font-semibold mb-2">6. Changes to This Policy</h2>
    <p class="text-gray-700 mb-4">
        We may update this policy from time to time. Please review it periodically for updates.
    </p>

    <h2 class="text-xl font-semibold mb-2">7. Contact Us</h2>
    <p class="text-gray-700 mb-4">
        If you have questions, contact us at: support@personalfinance.com.
    </p>

    <button onclick="changeBackground()" class="bg-blue-500 text-white rounded-lg px-4 py-2 hover:bg-blue-600 transition duration-300">Ganti Latar Belakang</button>
    <button onclick="history.back()" class="bg-gray-500 text-white rounded-lg px-4 py-2 hover:bg-gray-600 transition duration-300 ml-4">Kembali</button>
</div>

<script>
    function changeBackground() {
        const randomColor = '#' + Math.floor(Math.random() * 16777215).toString(16);
        document.body.style.backgroundColor = randomColor;
    }
</script>

</body>
</html>
