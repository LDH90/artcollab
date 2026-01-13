<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ChatMessage;
use App\Models\Product;
use App\Models\Settings;

class ChatbotService
{
    private $apiToken;
    private $model = 'microsoft/DialoGPT-medium';
    private $apiEndpoint = 'https://api-inference.huggingface.co/models/';

    public function __construct()
    {
        $this->apiToken = config('services.huggingface.api_key');
        
        if (empty($this->apiToken)) {
            Log::warning('Hugging Face API token is not configured - using free tier responses');
        }
    }

    /**
     * Get chatbot response for user message
     */
    public function getResponse(string $userMessage, string $sessionId, string $language = 'en'): string
    {
        // Get conversation history
        $history = ChatMessage::bySession($sessionId)->get();
        
        // Build context from history
        $context = $this->buildContext($history, $language);
        
        try {
            Log::info('Chat message processing', [
                'session_id' => $sessionId,
                'message_length' => strlen($userMessage),
                'language' => $language,
            ]);

            // Try Hugging Face API if token is configured
            if (!empty($this->apiToken)) {
                $reply = $this->callHuggingFaceAPI($userMessage, $context);
                if (!empty($reply)) {
                    // Save assistant response
                    ChatMessage::create([
                        'session_id' => $sessionId,
                        'role' => 'assistant',
                        'message' => $reply,
                        'language' => $language,
                    ]);

                    return $reply;
                }
            }

            // Fallback to intelligent rule-based responses
            $reply = $this->generateSmartResponse($userMessage, $language);
            
            // Save assistant response
            ChatMessage::create([
                'session_id' => $sessionId,
                'role' => 'assistant',
                'message' => $reply,
                'language' => $language,
            ]);

            return $reply;

        } catch (\Exception $e) {
            Log::error('ChatBot Exception: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
            return $this->getEscalationMessage($language);
        }
    }

    /**
     * Call Hugging Face Inference API
     */
    private function callHuggingFaceAPI(string $userMessage, string $context): ?string
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
            ])->timeout(10)->post($this->apiEndpoint . $this->model, [
                'inputs' => [
                    'past_user_inputs' => explode('|||', trim($context, '|||')),
                    'generated_responses' => [],
                    'text' => $userMessage,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['generated_text'])) {
                    return trim($data['generated_text']);
                } elseif (isset($data[0]['generated_text'])) {
                    return trim($data[0]['generated_text']);
                }
            }

            Log::warning('Hugging Face API response', ['status' => $response->status()]);
            return null;

        } catch (\Exception $e) {
            Log::warning('Hugging Face API error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Build context from conversation history
     */
    private function buildContext($history, $language): string
    {
        $context = '';
        
        foreach ($history->take(5) as $msg) {
            if ($msg->role === 'user') {
                $context .= $msg->message . '|||';
            }
        }

        return $context;
    }

    /**
     * Generate intelligent response based on keywords
     */
    private function generateSmartResponse(string $userMessage, string $language = 'en'): string
    {
        $message = strtolower($userMessage);

        // Check for phone number requests - VERY SPECIFIC CHECK
        if ((strpos($message, 'phone') !== false && strpos($message, 'number') !== false) ||
            (strpos($message, 'phone') !== false && strpos($message, 'call') !== false) ||
            (strpos($message, 'numero') !== false && strpos($message, 'telephone') !== false) ||
            (strpos($message, 'numéro') !== false && strpos($message, 'téléphone') !== false) ||
            (strpos($message, 'teléfono') !== false && strpos($message, 'llamar') !== false) ||
            strpos($message, 'phone number') !== false ||
            strpos($message, 'telephone number') !== false ||
            strpos($message, 'numero telephone') !== false ||
            strpos($message, 'numéro téléphone') !== false ||
            (strpos($message, 'can i') !== false && strpos($message, 'call') !== false) ||
            (strpos($message, 'can you') !== false && strpos($message, 'call') !== false) ||
            (strpos($message, 'can we') !== false && strpos($message, 'call') !== false) ||
            strpos($message, 'calling you') !== false ||
            strpos($message, 'appelle') !== false ||
            strpos($message, 'llamar') !== false) {
            return $this->getPhoneNumberResponse($language);
        }

        // Check for services questions - HIGH PRIORITY
        if ($this->containsKeywords($message, ['service', 'services', 'what do you offer', 'what do you do', 'offerings', 'do you offer', 'services you', 'offrez', 'offreces', 'servicios', 'ofreces'])) {
            return $this->getServicesResponse($language);
        }

        // Check for min/max price questions FIRST
        if ($this->containsKeywords($message, ['highest', 'lowest', 'minimum', 'maximum', 'cheapest', 'expensive', 'most', 'least', 'range', 'plus cher', 'moins cher', 'intervalle', 'máximo', 'mínimo', 'más caro', 'más barato'])) {
            return $this->getPriceRangeResponse($language);
        }

        // Check if asking about a specific product first
        $productResponse = $this->searchProductPrice($userMessage, $language);
        if ($productResponse) {
            return $productResponse;
        }

        // Bulk/Discount questions - CHECK FIRST (high priority)
        if ($this->containsKeywords($message, ['bulk', 'discount', 'volume', '4 order', '5 order', '10 order', 'multiple', 'repeat', 'remise', 'grossiste', 'descuento', 'cantidad', 'pedidos múltiples'])) {
            return $this->getBulkDiscountResponse($language);
        }

        // Pricing questions
        if ($this->containsKeywords($message, ['price', 'cost', 'how much', 'pricing', 'tarif', 'prix', 'costo', 'precio'])) {
            return $this->getPricingResponse($language);
        }

        // Design/Custom questions
        if ($this->containsKeywords($message, ['design', 'custom', 'embroidery', 'printing', 'personnalis', 'broderie', 'personaliz', 'bordado'])) {
            return $this->getDesignResponse($language);
        }

        // Order/Process questions
        if ($this->containsKeywords($message, ['order', 'process', 'how', 'commande', 'processus', 'pedido', 'proceso'])) {
            return $this->getOrderResponse($language);
        }

        // Contact/Support - MORE KEYWORDS
        if ($this->containsKeywords($message, ['contact', 'email', 'support', 'help', 'aide', 'ayuda', 'soporte', 'phone', 'telephone', 'address', 'social', 'instagram', 'facebook', 'whatsapp', 'how to reach', 'reach out', 'get in touch', 'join', 'connect', 'adresse', 'téléphone', 'redes', 'dirección', 'teléfono'])) {
            return $this->getContactResponse($language);
        }

        // Time/Delivery questions
        if ($this->containsKeywords($message, ['time', 'delivery', 'how long', 'deadline', 'délai', 'livraison', 'plazo', 'entrega'])) {
            return $this->getTimelineResponse($language);
        }

        // Default friendly response
        return $this->getDefaultResponse($language);
    }

    /**
     * Services response - detailed
     */
    private function getServicesResponse(string $language): string
    {
        if ($language === 'fr') {
            return "📋 Voici nos services:\n\n🎨 **Design Personnalisé** - Broderie et impression professionnelle\n📦 **Commandes en Gros** - Remises pour volumes\n💼 **Consultation** - Aide pour choisir le meilleur design\n⚡ **Production Rapide** - Délais compétitifs\n\nVisitez /prices pour commencer! 😊";
        } elseif ($language === 'es') {
            return "📋 Nuestros servicios:\n\n🎨 **Diseño Personalizado** - Bordado e impresión profesional\n📦 **Pedidos al por Mayor** - Descuentos por volumen\n💼 **Consultoría** - Ayuda para elegir el mejor diseño\n⚡ **Producción Rápida** - Plazos competitivos\n\n¡Visita /prices para comenzar! 😊";
        }

        return "📋 Here are our services:\n\n🎨 **Custom Design** - Professional embroidery & printing\n📦 **Bulk Orders** - Discounts for volumes\n💼 **Consultation** - Help choosing your design\n⚡ **Fast Production** - Competitive timelines\n\nVisit /prices to get started! 😊";
    }

    /**
     * Phone number specific response
     */
    private function getPhoneNumberResponse(string $language): string
    {
        if ($language === 'fr') {
            return "📞 Nous ne proposons pas de support par téléphone pour le moment, mais vous pouvez:\n• Nous envoyer un email: hello@seawearstudio.com\n• Remplir le formulaire: /contact\n• Nous vous répondrons rapidement! 😊";
        } elseif ($language === 'es') {
            return "📞 No ofrecemos soporte telefónico por el momento, pero puedes:\n• Enviarnos un email: hello@seawearstudio.com\n• Rellenar el formulario: /contact\n• ¡Te responderemos rápidamente! 😊";
        }

        return "📞 We don't offer phone support at the moment, but you can:\n• Email us: hello@seawearstudio.com\n• Fill the contact form: /contact\n• We'll respond quickly! 😊";
    }

    /**
     * Get price range (min and max) from database
     */
    private function getPriceRangeResponse(string $language): string
    {
        try {
            $minPrice = Product::min('price');
            $maxPrice = Product::max('price');

            // Get product names for min and max
            $cheapestProduct = Product::where('price', $minPrice)->first();
            $expensiveProduct = Product::where('price', $maxPrice)->first();

            $cheapestName = $cheapestProduct?->name ?? 'products';
            $expensiveName = $expensiveProduct?->name ?? 'products';

            if ($language === 'fr') {
                return "💰 Notre gamme de prix varie de €{$minPrice} (le plus abordable: {$cheapestName}) à €{$maxPrice} (le plus élevé: {$expensiveName}). Consultez /prices pour tous les produits! 😊";
            } elseif ($language === 'es') {
                return "💰 Nuestro rango de precios va desde €{$minPrice} (más asequible: {$cheapestName}) hasta €{$maxPrice} (más caro: {$expensiveName}). ¡Consulta /prices para todos los productos! 😊";
            }

            return "💰 Our price range is from €{$minPrice} (most affordable: {$cheapestName}) to €{$maxPrice} (premium: {$expensiveName}). Check /prices for all products! 😊";
        } catch (\Exception $e) {
            Log::warning('Price range error: ' . $e->getMessage());
            return $this->getPricingResponse($language);
        }
    }

    /**
     * Search for product in database and return price
     */
    private function searchProductPrice(string $userMessage, string $language): ?string
    {
        try {
            // Get all products
            $products = Product::all();
            
            if ($products->isEmpty()) {
                return null;
            }

            $messageLower = strtolower($userMessage);

            // Search for product name in message
            foreach ($products as $product) {
                $productNameLower = strtolower($product->name);
                
                // Check if product name is mentioned
                if (strpos($messageLower, $productNameLower) !== false) {
                    return $this->formatProductResponse($product, $language);
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::warning('Product search error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Format product price response
     */
    private function formatProductResponse(Product $product, string $language): string
    {
        $price = $product->price ?? 'N/A';
        $name = $product->name;

        if ($language === 'fr') {
            return "✨ Le {$name} coûte {$price} €. C'est un excellent choix! Vous pouvez commencer votre devis sur /prices 😊";
        } elseif ($language === 'es') {
            return "✨ El {$name} cuesta {$price} €. ¡Es una excelente opción! Puedes comenzar tu presupuesto en /prices 😊";
        }

        return "✨ The {$name} costs {$price} €. Great choice! You can start your quote on /prices 😊";
    }

    /**
     * Check if message contains any keywords
     */
    private function containsKeywords(string $message, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (strpos($message, strtolower($keyword)) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Pricing response
     */
    private function getPricingResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Nos tarifs commencent à €5 pour les petits designs (≤10cm) et €8 pour les grands designs (>10cm). Visitez notre page /prices pour voir tous les détails et obtenir un devis personnalisé! 😊";
        } elseif ($language === 'es') {
            return "Nuestros precios comienzan en €5 para diseños pequeños (≤10cm) y €8 para diseños grandes (>10cm). ¡Visita nuestra página /prices para ver todos los detalles! 😊";
        }
        
        return "Our pricing starts at €5 for small designs (≤10cm) and €8 for large designs (>10cm). Visit our /prices page for personalized quotes! 😊";
    }

    /**
     * Bulk/Volume discount response
     */
    private function getBulkDiscountResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Excellente question! Oui, nous offrons des remises pour les commandes en gros et les volumes importants. La remise dépend de la quantité et du type de design. Visitez /prices ou contactez notre équipe à hello@seawearstudio.com pour obtenir un devis personnalisé! 💰";
        } elseif ($language === 'es') {
            return "¡Excelente pregunta! Sí, ofrecemos descuentos por volumen y pedidos múltiples. El descuento depende de la cantidad y el tipo de diseño. ¡Visita /prices o contacta a nuestro equipo en hello@seawearstudio.com para un presupuesto personalizado! 💰";
        }
        
        return "Great question! Yes, we offer discounts for bulk orders and multiple orders. Discounts depend on quantity and design type. Visit /prices or contact our team at hello@seawearstudio.com for a personalized quote! 💰";
    }

    /**
     * Design response
     */
    private function getDesignResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Nous offrons des services de design personnalisé avec broderie et impression professionnelle. Notre équipe examinera votre demande et vous fournira un devis. Voulez-vous commencer? Visitez /prices! 🎨";
        } elseif ($language === 'es') {
            return "Ofrecemos servicios de diseño personalizado con bordado e impresión profesional. Nuestro equipo revisará tu solicitud. ¡Visita /prices para comenzar! 🎨";
        }
        
        return "We offer custom design services with professional embroidery and printing. Our team will review your request and provide a quote. Start with /prices! 🎨";
    }

    /**
     * Order process response
     */
    private function getOrderResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Voici notre processus: 1) Visitez /prices et remplissez un devis 2) Notre équipe examine votre demande 3) Vous recevez une confirmation 4) Production et livraison. Simple! 📋";
        } elseif ($language === 'es') {
            return "Nuestro proceso: 1) Visita /prices y solicita un presupuesto 2) Nuestro equipo revisa 3) Confirma 4) Producción. ¡Fácil! 📋";
        }
        
        return "Our process: 1) Visit /prices & request a quote 2) Our team reviews 3) Get confirmation 4) Production & delivery. Simple! 📋";
    }

    /**
     * Contact/support response - Dynamic from Database
     */
    private function getContactResponse(string $language): string
    {
        try {
            // Get contact info from Settings database
            $email = Settings::getData('email') ?? 'hello@seawearstudio.com';
            $phone = Settings::getData('phone') ?? '+1 (555) 123-4567';
            
            if ($language === 'fr') {
                return "📧 Vous pouvez nous contacter:\n• Email: {$email}\n• Téléphone: {$phone}\n• Formulaire: /contact\n• Nous vous répondrons rapidement! 😊";
            } elseif ($language === 'es') {
                return "📧 Puedes contactarnos en:\n• Email: {$email}\n• Teléfono: {$phone}\n• Formulario: /contact\n• ¡Te responderemos rápidamente! 😊";
            }
            
            return "📧 You can reach us at:\n• Email: {$email}\n• Phone: {$phone}\n• Contact form: /contact\n• We'll respond quickly! 😊";
        } catch (\Exception $e) {
            Log::warning('Settings retrieval error: ' . $e->getMessage());
            // Fallback to defaults
            return $this->getContactResponseFallback($language);
        }
    }

    /**
     * Contact response fallback (if Settings not available)
     */
    private function getContactResponseFallback(string $language): string
    {
        if ($language === 'fr') {
            return "📧 Vous pouvez nous contacter:\n• Email: hello@seawearstudio.com\n• Formulaire: /contact\n• Nous vous répondrons rapidement! 😊";
        } elseif ($language === 'es') {
            return "📧 Puedes contactarnos en:\n• Email: hello@seawearstudio.com\n• Formulario: /contact\n• ¡Te responderemos rápidamente! 😊";
        }
        
        return "📧 You can reach us at:\n• Email: hello@seawearstudio.com\n• Contact form: /contact\n• We'll respond quickly! 😊";
    }

    /**
     * Timeline/delivery response
     */
    private function getTimelineResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Les délais de production dépendent de la complexité du design et du volume. Nous vous fournirons une estimation précise lors de la confirmation de votre commande. ⏱️";
        } elseif ($language === 'es') {
            return "Los tiempos de producción dependen de la complejidad y el volumen. Te daremos una estimación exacta al confirmar tu pedido. ⏱️";
        }
        
        return "Production timeline depends on design complexity and order volume. We'll provide exact estimates upon order confirmation. ⏱️";
    }

    /**
     * Default friendly response
     */
    private function getDefaultResponse(string $language): string
    {
        if ($language === 'fr') {
            return "Je suis l'assistant Seawear Studio! Je peux vous aider avec les questions sur nos designs, tarifs et processus de commande. Comment puis-je vous aider? 😊";
        } elseif ($language === 'es') {
            return "¡Soy el asistente de Seawear Studio! Puedo ayudarte con preguntas sobre diseños, precios y procesos de pedido. ¿Cómo puedo ayudarte? 😊";
        }
        
        return "Hi! I'm the Seawear Studio assistant! I can help with questions about our designs, pricing, and order process. How can I help? 😊";
    }

    /**
     * System prompt with company information
     */
    private function getSystemPrompt($language = 'en'): string
    {
        $baseInfo = "You are a helpful customer support assistant for Seawear Studio, a professional custom apparel design company.\n\n";
        
        $companyInfo = "Company Information:\n";
        $companyInfo .= "- Name: Seawear Studio\n";
        $companyInfo .= "- Services: Custom design, bulk orders, consultation\n";
        $companyInfo .= "- Products: Custom designed apparel with professional embroidery and printing\n";
        $companyInfo .= "- Pricing: Starting from €5 for small designs (≤10cm), €8 for large designs (>10cm)\n";
        $companyInfo .= "- Design Process: Quote request → Team review → Production confirmation\n";
        $companyInfo .= "- Contact: hello@seawearstudio.com\n\n";

        $instructions = "Instructions:\n";
        $instructions .= "1. Be friendly and professional\n";
        $instructions .= "2. Answer questions about products, pricing, and services\n";
        $instructions .= "3. If customer wants to proceed with order, direct them to /prices\n";
        $instructions .= "4. For complex requests, offer to escalate to human support\n";
        $instructions .= "5. Keep responses concise (max 3-4 sentences)\n";
        $instructions .= "6. Respond in the customer's preferred language\n";

        if ($language === 'fr') {
            return $this->getSystemPromptFR();
        } elseif ($language === 'es') {
            return $this->getSystemPromptES();
        }

        return $baseInfo . $companyInfo . $instructions;
    }

    private function getSystemPromptFR(): string
    {
        $baseInfo = "Vous êtes un assistant du service client pour Seawear Studio, une entreprise de conception d'apparel personnalisée.\n\n";
        
        $companyInfo = "Informations sur l'entreprise:\n";
        $companyInfo .= "- Nom: Seawear Studio\n";
        $companyInfo .= "- Services: Design personnalisé, commandes en gros, consultation\n";
        $companyInfo .= "- Produits: Apparel personnalisé avec broderie et impression professionnelle\n";
        $companyInfo .= "- Tarification: À partir de 5€ pour petits designs (≤10cm), 8€ pour grands designs (>10cm)\n";
        $companyInfo .= "- Processus: Demande de devis → Examen de l'équipe → Confirmation de production\n";
        $companyInfo .= "- Contact: hello@seawearstudio.com\n\n";

        $instructions = "Instructions:\n";
        $instructions .= "1. Soyez amical et professionnel\n";
        $instructions .= "2. Répondez aux questions sur les produits, prix et services\n";
        $instructions .= "3. Si le client veut commander, dirigez-le vers /prices\n";
        $instructions .= "4. Pour les demandes complexes, proposez une escalade\n";
        $instructions .= "5. Gardez les réponses concises\n";
        $instructions .= "6. Répondez dans la langue du client\n";

        return $baseInfo . $companyInfo . $instructions;
    }

    private function getSystemPromptES(): string
    {
        $baseInfo = "Eres un asistente de soporte al cliente para Seawear Studio, una empresa de diseño de prendas personalizadas.\n\n";
        
        $companyInfo = "Información de la empresa:\n";
        $companyInfo .= "- Nombre: Seawear Studio\n";
        $companyInfo .= "- Servicios: Diseño personalizado, pedidos al por mayor, consultoría\n";
        $companyInfo .= "- Productos: Prendas personalizadas con bordado e impresión profesional\n";
        $companyInfo .= "- Precios: Desde €5 para diseños pequeños (≤10cm), €8 para diseños grandes (>10cm)\n";
        $companyInfo .= "- Proceso: Solicitud de presupuesto → Revisión del equipo → Confirmación de producción\n";
        $companyInfo .= "- Contacto: hello@seawearstudio.com\n\n";

        $instructions = "Instrucciones:\n";
        $instructions .= "1. Sé amable y profesional\n";
        $instructions .= "2. Responde preguntas sobre productos, precios y servicios\n";
        $instructions .= "3. Si el cliente quiere hacer un pedido, dirígelo a /prices\n";
        $instructions .= "4. Para solicitudes complejas, ofrece escalar a soporte humano\n";
        $instructions .= "5. Mantén las respuestas concisas\n";
        $instructions .= "6. Responde en el idioma del cliente\n";

        return $baseInfo . $companyInfo . $instructions;
    }

    /**
     * Get predefined quick replies
     */
    public function getQuickReplies($language = 'en'): array
    {
        $replies = [
            'en' => [
                'How much does custom design cost?' => 'pricing',
                'I want to place an order' => 'order',
                'Tell me about your services' => 'services',
                'How does the design process work?' => 'process',
                'Can I get a bulk discount?' => 'bulk',
                'Contact a human agent' => 'escalate',
            ],
            'fr' => [
                'Combien coûte un design personnalisé?' => 'pricing',
                'Je veux passer une commande' => 'order',
                'Parlez-moi de vos services' => 'services',
                'Comment fonctionne le processus de conception?' => 'process',
                'Puis-je obtenir une remise en gros?' => 'bulk',
                'Contactez un agent humain' => 'escalate',
            ],
            'es' => [
                '¿Cuánto cuesta un diseño personalizado?' => 'pricing',
                'Quiero hacer un pedido' => 'order',
                'Háblame de tus servicios' => 'services',
                '¿Cómo funciona el proceso de diseño?' => 'process',
                '¿Puedo obtener un descuento por volumen?' => 'bulk',
                'Contactar a un agente humano' => 'escalate',
            ],
        ];

        return $replies[$language] ?? $replies['en'];
    }

    /**
     * Escalate conversation to human support
     */
    public function escalate(string $sessionId, string $reason = ''): void
    {
        ChatMessage::bySession($sessionId)->update([
            'status' => 'escalated',
            'escalation_reason' => $reason,
        ]);
    }

    /**
     * Get escalation message
     */
    private function getEscalationMessage($language = 'en'): string
    {
        $messages = [
            'en' => "I'm having trouble processing your request. A human agent will contact you shortly at hello@seawearstudio.com. Thank you for your patience!",
            'fr' => "J'ai du mal à traiter votre demande. Un agent humain vous contactera bientôt à hello@seawearstudio.com. Merci de votre patience!",
            'es' => "Tengo problemas para procesar su solicitud. Un agente humano se pondrá en contacto con usted pronto en hello@seawearstudio.com. ¡Gracias por su paciencia!",
        ];

        return $messages[$language] ?? $messages['en'];
    }

    /**
     * Get conversation history for session
     */
    public function getConversationHistory(string $sessionId): array
    {
        return ChatMessage::bySession($sessionId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($msg) => [
                'role' => $msg->role,
                'message' => $msg->message,
                'timestamp' => $msg->created_at,
                'isQuickReply' => $msg->is_quick_reply,
            ])
            ->toArray();
    }
}
