<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/otimizacao-de-performance/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Otimização de Performance de Sistemas | ON Solutions Brasil",
    "description": "Otimização de performance para sistemas lentos: sistema lento custa clientes, produtividade e reputação. Fale com a ON e peça orçamento no WhatsApp.",
    "keywords": "otimização de performance, sistema lento, melhorar performance de sistema, otimização de banco de dados, otimização de site, tuning de aplicação, performance web",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Otimização de Performance de Sistemas | ON Solutions Brasil",
    "og_description": "Otimização de performance para sistemas lentos: sistema lento custa clientes, produtividade e reputação. Fale com a ON e peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Otimização de performance | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/logo-on.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Otimização de performance",
    "service_type": "Otimização de performance de sistemas",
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
    "hash": "$2y$12$gtwaMJ6/lowjBLLdPgNwFuRpKS0s.oiCfRcTNxaE6djrQuTsNdqPK"
  }
}
JSON;
return json_decode($json, true);
