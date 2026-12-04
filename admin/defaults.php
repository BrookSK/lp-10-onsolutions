<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/chatbot-whatsapp/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Chatbot para WhatsApp: Atendimento 24h | ON Solutions Brasil",
    "description": "Chatbot para WhatsApp que automatiza o atendimento e as vendas da sua empresa 24 horas por dia. Desenvolvido pela ON Solutions Brasil. Peça orçamento.",
    "keywords": "chatbot para whatsapp, chatbot whatsapp empresas, bot de atendimento, automação de whatsapp, atendimento automatizado, whatsapp api, chatbot com ia",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Chatbot para WhatsApp: Atendimento 24h | ON Solutions Brasil",
    "og_description": "Chatbot para WhatsApp que automatiza o atendimento e as vendas da sua empresa 24 horas por dia. Desenvolvido pela ON Solutions Brasil. Peça orçamento.",
    "og_image": "og-image.png",
    "og_image_alt": "Chatbot para WhatsApp | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/on-logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Chatbot para WhatsApp",
    "service_type": "Desenvolvimento de chatbot",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$uXHf966Q/odpHKCo6CoqDu56OmGmMvHaMQz8gWhz2Nr1RuI61U8Jm"
  }
}
JSON;
return json_decode($json, true);
