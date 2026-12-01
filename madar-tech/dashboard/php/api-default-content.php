<?php
declare(strict_types=1);

function default_site_content(): array
{
    return [
        'heroTitle' => 'مساحتك للتعلم، التطور، وصناعة الفرص',
        'heroDesc' => 'مدار تك مؤسسة تعليمية وتدريبية في خانيونس، نعمل على توفير بيئة تساعد الطالب والخريجين والشباب على تطوير مهاراتهم، واكتساب الخبرات العملية، والانطلاق نحو فرص جديدة.',
        'aboutTitle' => 'نتعلم اليوم لنصنع فرص الغد',
        'aboutDesc' => 'مدار تك مؤسسة تعليمية وتدريبية تسعى إلى ربط المعرفة الأكاديمية بالتطبيق العملي، من خلال تقديم برامج تدريبية وأنشطة تعليمية تساعد الشباب على تطوير قدراتهم ومواكبة متطلبات سوق العمل.',
        'theme' => [
            'oxfordBlue' => '#03213D',
            'freshLime' => '#D5E159',
            'graphite' => '#333333',
            'paleSilver' => '#DAD9D9',
        ],
        'siteSettings' => [
            'siteName' => 'مدار تك',
            'contactEmail' => 'madartech1@gmail.com',
            'location' => 'خانيونس – بجانب المحكمة الشرعية',
            'instagramUrl' => 'https://www.instagram.com/madar_tech0',
            'whatsappNumber' => '972598202765',
        ],
        'services' => [
            ['icon' => 'fa-solid fa-chalkboard-user', 'title' => 'التدريب والتطوير', 'description' => 'برامج تدريبية متخصصة تهدف إلى تطوير المهارات التقنية والمهنية من خلال التعلم والتطبيق.'],
            ['icon' => 'fa-solid fa-people-group', 'title' => 'مساحات العمل المشتركة', 'description' => 'بيئة مناسبة للطالب والمستقلين وأصحاب المشاريع لإنجاز أعمالهم وتبادل الأفكار.'],
            ['icon' => 'fa-solid fa-building-columns', 'title' => 'القاعات التدريبية', 'description' => 'قاعات مجهزة لاستضافة الدورات التدريبية والاجتماعات والفعاليات والأنشطة.'],
            ['icon' => 'fa-solid fa-lightbulb', 'title' => 'الأنشطة التعليمية', 'description' => 'لقاءات ومبادرات تعليمية تساهم في نشر المعرفة وتبادل الخبرات.'],
        ],
        'programs' => [
            ['icon' => 'fa-solid fa-code', 'title' => 'Front-End Development', 'description' => 'تعلّم أساسيات تطوير واجهات المواقع الإلكترونية.'],
            ['icon' => 'fa-solid fa-robot', 'title' => 'Artificial Intelligence', 'description' => 'التعرف على أدوات الذكاء الاصطناعي وتطبيقاتها العملية.'],
            ['icon' => 'fa-solid fa-laptop-code', 'title' => 'Digital Skills', 'description' => 'تطوير المهارات الرقمية واستخدام الأدوات التقنية.'],
        ],
    ];
}
