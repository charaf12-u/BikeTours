<?php
// language detection
$lang = $_GET['lang'] ?? 'en';

// translations
$translations = [
    'en' => [
        'home' => 'Home',
        'fleet' => 'The Fleet',
        'experiences' => 'Experiences',
        'safety' => 'Safety',
        'contact' => 'Contact',
        'whatsapp' => 'Whatsapp',
        'inner' => 'Unleash Your Inner Explorer.',
        'biks' => 'Premium e-bikes, mountain beasts, and city cruisers.',
        'Experience_ride' => 'Experience the freedom of the ride.',
        'our_bikes' => 'Explore Our Fleet',
        'mountain' => 'Mountain Bike',
        'electric' => 'Electric Bike',
        'city' => 'City Bike',
        'reserve' => 'Reserve Now',
        'details' => 'View Details',
        'price_h' => 'per hour',
        'our_trips' => 'Beni Mellal Adventures',
        'discover_trips' => 'Guided Scenic Trips',
        'book_trip' => 'Book Now',
        'quick_links' => 'Quick Links',
        'trip_price' => 'Price',
        'trip_duration' => 'Duration',
        'trip_person' => 'per person',
    ],

    'fr' => [
        'home' => 'Accueil',
        'fleet' => 'La Flotte',
        'experiences' => 'Expériences',
        'safety' => 'Sécurité',
        'contact' => 'Contact',
        'whatsapp' => 'Whatsapp',
        'our_bikes' => 'Découvrez Notre Flotte',
        'mountain' => 'VTT',
        'electric' => 'Vélo Électrique',
        'city' => 'Vélo de Ville',
        'reserve' => 'Réserver Maintenant',
        'details' => 'Voir Détails',
        'price_h' => 'par heure',
        'our_trips' => 'Aventures à Beni Mellal',
        'discover_trips' => 'Excursions Guidées',
        'book_trip' => 'Réserver',
        'quick_links' => 'Liens Rapides',
        'trip_price' => 'Prix',
        'trip_duration' => 'Durée',
        'trip_person' => 'par personne',
    ],

    'ar' => [
        'home' => 'الرئيسية',
        'fleet' => 'الدراجات',
        'experiences' => 'التجارب',
        'safety' => 'السلامة',
        'contact' => 'اتصل بنا',
        'whatsapp' => 'واتساب',
        'our_bikes' => 'استكشف أسطولنا',
        'mountain' => 'دراجة جبلية',
        'electric' => 'دراجة كهربائية',
        'city' => 'دراجة مدينة',
        'reserve' => 'احجز الآن',
        'details' => 'عرض التفاصيل',
        'price_h' => 'في الساعة',
        'our_trips' => 'مغامرات بني ملال',
        'discover_trips' => 'رحلات سياحية موجهة',
        'book_trip' => 'احجز الآن',
        'quick_links' => 'روابط سريعة',
        'trip_price' => 'الثمن',
        'trip_duration' => 'المدة',
        'trip_person' => 'للشخص الواحد',
    ]

];

// fallback
$t = $translations[$lang] ?? $translations['en'];
