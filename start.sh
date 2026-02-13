#!/bin/bash

# AcademicHub Development Server Startup Script

echo "🚀 Starting AcademicHub Development Server..."
echo ""

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 7.4 or higher."
    exit 1
fi

# Get PHP version
PHP_VERSION=$(php -v | head -n 1 | cut -d " " -f 2 | cut -d "." -f 1,2)
echo "✅ PHP version: $PHP_VERSION"

# Check if we're in the right directory
if [ ! -f "index.php" ]; then
    echo "❌ index.php not found. Please run this script from the website directory."
    exit 1
fi

# Create data directory if it doesn't exist
if [ ! -d "data" ]; then
    echo "📁 Creating data directory..."
    mkdir -p data
fi

# Initialize data files if they don't exist
if [ ! -f "data/config.json" ]; then
    echo "📝 Initializing config.json..."
    cat > data/config.json << 'EOF'
{
    "site_name": "AcademicHub",
    "site_description": "A student-focused platform for knowledge sharing and collaborative learning",
    "maintenance_mode": false,
    "registration_enabled": true,
    "default_user_role": "normal",
    "coin_rewards": {
        "problem_solved": {
            "very_easy": 5,
            "easy": 10,
            "medium": 20,
            "normal": 30,
            "hard": 50,
            "very_hard": 80,
            "insane": 150
        },
        "wiki_article": {
            "base": 10,
            "quality_bonus": 20
        },
        "daily_login": 5
    }
}
EOF
fi

if [ ! -f "data/users.json" ]; then
    echo "📝 Initializing users.json..."
    echo '{"users": [], "next_id": 1}' > data/users.json
fi

if [ ! -f "data/wiki_articles.json" ]; then
    echo "📝 Initializing wiki_articles.json..."
    echo '{"articles": [], "next_id": 1}' > data/wiki_articles.json
fi

if [ ! -f "data/problems.json" ]; then
    echo "📝 Initializing problems.json..."
    echo '{"problems": [], "next_id": 1}' > data/problems.json
fi

if [ ! -f "data/chat_messages.json" ]; then
    echo "📝 Initializing chat_messages.json..."
    echo '{"messages": []}' > data/chat_messages.json
fi

if [ ! -f "data/economy.json" ]; then
    echo "📝 Initializing economy.json..."
    echo '{"balances": {}, "transactions": [], "next_transaction_id": 1}' > data/economy.json
fi

echo ""
echo "✅ Data files initialized!"
echo ""

# Start PHP development server
PORT=${1:-8080}
echo "🌐 Starting server on http://localhost:$PORT"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

php -S localhost:$PORT
