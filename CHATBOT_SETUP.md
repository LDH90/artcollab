# Chatbot Setup Guide

Your Seawear Studio website now includes an AI-powered chatbot powered by OpenAI! Here's how to set it up:

## Installation Steps

### 1. Add OpenAI API Key to .env
```env
OPENAI_API_KEY=sk-your-api-key-here
```

Get your API key from: https://platform.openai.com/account/api-keys

### 2. Run Database Migration
```bash
php artisan migrate
```

This creates the `chat_messages` table to store all conversations.

### 3. Test the Chatbot
The chatbot widget will automatically appear on all pages in the bottom-right corner.

## Features

✅ **AI-Powered Responses** - Uses GPT-3.5-turbo to understand and respond intelligently
✅ **Multi-Language Support** - English, French, and Spanish
✅ **Quick Reply Buttons** - Predefined buttons for common questions
✅ **Escalation to Human Support** - Customers can request to talk to a human
✅ **Session Management** - Maintains conversation history
✅ **Filament Dashboard** - View all conversations in your admin panel
✅ **Company Knowledge** - Trained on your products, pricing, and services

## Chatbot Capabilities

The chatbot can help customers with:
- **Product Information** - Details about services and offerings
- **Pricing Questions** - Design costs, volume discounts
- **Service Explanations** - How the design process works
- **Order Process** - Directing to the pricing calculator
- **Contact Information** - Email and support details

## Quick Replies (Multilingual)

### English
- How much does custom design cost?
- I want to place an order
- Tell me about your services
- How does the design process work?
- Can I get a bulk discount?
- Contact a human agent

### French
- Combien coûte un design personnalisé?
- Je veux passer une commande
- Parlez-moi de vos services
- Comment fonctionne le processus de conception?
- Puis-je obtenir une remise en gros?
- Contactez un agent humain

### Spanish
- ¿Cuánto cuesta un diseño personalizado?
- Quiero hacer un pedido
- Háblame de tus servicios
- ¿Cómo funciona el proceso de diseño?
- ¿Puedo obtener un descuento por volumen?
- Contactar a un agente humano

## Files Created

```
app/
├── Models/ChatMessage.php
├── Services/ChatbotService.php
├── Http/Controllers/ChatController.php
└── Filament/Resources/ChatMessages/
    ├── ChatMessageResource.php
    ├── Pages/ListChatMessages.php
    └── Pages/ViewChatMessage.php

resources/views/
└── components/chat-widget.blade.php

database/migrations/
└── 2025_01_13_create_chat_messages_table.php

routes/
└── web.php (chat API routes added)

config/
└── services.php (OpenAI config added)
```

## API Endpoints

All endpoints require CSRF token:

### Send Message
```
POST /api/chat/message
{
    "message": "How much does a design cost?",
    "session_id": "unique_session_id",
    "language": "en"
}
```

### Get Quick Replies
```
GET /api/chat/quick-replies?language=en
```

### Get Conversation History
```
GET /api/chat/history?session_id=unique_session_id
```

### Escalate to Human
```
POST /api/chat/escalate
{
    "session_id": "unique_session_id",
    "reason": "I need to speak with a human"
}
```

## Managing Conversations

View all chatbot conversations in your Filament dashboard:
1. Go to `admin.yourdomain.com`
2. Click "Chat Messages" in the sidebar
3. Filter by status, language, or role
4. Click any conversation to view full details

**Escalated conversations** show a red badge to prioritize them.

## Customization

### Change System Prompt
Edit `app/Services/ChatbotService.php`:
- Modify `getSystemPrompt()` method to change personality
- Modify `getSystemPromptFR()` and `getSystemPromptES()` for translations

### Add More Languages
1. Add a new method: `getSystemPromptDE()` for German
2. Update quick replies in `getQuickReplies()`
3. Add language code to validation rules in `ChatController.php`

### Adjust Model Parameters
In `ChatbotService.php`:
```php
private $model = 'gpt-3.5-turbo'; // or 'gpt-4'
private $maxTokens = 500; // Response length
```

## Troubleshooting

### Chatbot not responding
1. Check that `OPENAI_API_KEY` is set correctly in .env
2. Verify API key has credits and is not rate-limited
3. Check database connection: `php artisan migrate`
4. View browser console for JavaScript errors

### Messages not saving
1. Run migrations: `php artisan migrate`
2. Check database permissions
3. Verify CSRF token is being sent in requests

### Widget not showing
1. Clear browser cache
2. Check that `@include('components.chat-widget')` is in your layout
3. Verify no JavaScript errors in console

## Support

For issues with OpenAI API:
- https://help.openai.com/
- https://community.openai.com/

For Laravel/Filament issues:
- Documentation: https://laravel.com
- https://filamentphp.com

---

**Enjoy your new chatbot! 🤖**
