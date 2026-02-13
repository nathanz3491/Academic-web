#!/usr/bin/env bash
# Render start script for Project Nathan

# Create data directory if not exists
mkdir -p data

# Initialize JSON database files if they don't exist
[ ! -f data/users.json ] && echo '{"users":[],"next_id":1}' > data/users.json
[ ! -f data/sessions.json ] && echo '{"sessions":[]}' > data/sessions.json
[ ! -f data/wiki_articles.json ] && echo '{"articles":[],"next_id":1}' > data/wiki_articles.json
[ ! -f data/problems.json ] && echo '{"problems":[],"next_id":1}' > data/problems.json
[ ! -f data/chat_messages.json ] && echo '{"messages":[],"next_id":1}' > data/chat_messages.json
[ ! -f data/economy.json ] && echo '{"balances":{},"transactions":[],"next_transaction_id":1}' > data/economy.json
[ ! -f data/config.json ] && cat > data/config.json << 'EOF'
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

# Start PHP built-in server
php -S 0.0.0.0:$PORT
