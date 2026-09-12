<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Faq;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users -----------------------------------------------------------
        $admin = User::create([
            'name' => 'مدير الأكاديمية',
            'email' => 'admin@skillup.ps',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '+970594148171',
        ]);

        $instructorUser = User::create([
            'name' => 'أحمد خالد',
            'email' => 'instructor@skillup.ps',
            'password' => 'password',
            'role' => 'instructor',
        ]);

        $student = User::create([
            'name' => 'محمد سامي',
            'email' => 'student@skillup.ps',
            'password' => 'password',
            'role' => 'student',
        ]);

        $students = collect([
            ['name' => 'سارة أحمد', 'email' => 'sara@example.com'],
            ['name' => 'يوسف علي', 'email' => 'yousef@example.com'],
            ['name' => 'ليان محمود', 'email' => 'layan@example.com'],
            ['name' => 'عمر حسن', 'email' => 'omar@example.com'],
        ])->map(fn ($s) => User::create($s + ['password' => 'password', 'role' => 'student']));

        // Categories (from the SkillUp document) --------------------------
        $categories = collect([
            ['name_ar' => 'البرمجة وتطوير الويب', 'name_en' => 'Programming & Web Development', 'slug' => 'web-development', 'icon' => 'bi-code-slash'],
            ['name_ar' => 'التصميم الجرافيكي', 'name_en' => 'Graphic Design', 'slug' => 'graphic-design', 'icon' => 'bi-palette'],
            ['name_ar' => 'صناعة المحتوى والمونتاج', 'name_en' => 'Content Creation & Editing', 'slug' => 'content-creation', 'icon' => 'bi-camera-reels'],
            ['name_ar' => 'التصوير بالموبايل', 'name_en' => 'Mobile Photography', 'slug' => 'mobile-photography', 'icon' => 'bi-phone'],
            ['name_ar' => 'التسويق الإلكتروني', 'name_en' => 'Digital Marketing', 'slug' => 'digital-marketing', 'icon' => 'bi-megaphone'],
            ['name_ar' => 'الذكاء الاصطناعي', 'name_en' => 'Artificial Intelligence', 'slug' => 'artificial-intelligence', 'icon' => 'bi-robot'],
            ['name_ar' => 'العمل الحر', 'name_en' => 'Freelancing', 'slug' => 'freelancing', 'icon' => 'bi-briefcase'],
            ['name_ar' => 'مهارات التواصل والقيادة', 'name_en' => 'Communication & Leadership', 'slug' => 'communication-leadership', 'icon' => 'bi-people'],
        ])->map(fn ($c) => Category::create($c));

        // Instructors -----------------------------------------------------
        $instructors = collect([
            [
                'user_id' => $instructorUser->id,
                'name_ar' => 'أحمد خالد', 'name_en' => 'Ahmad Khaled',
                'title_ar' => 'مطور ويب ومدرب برمجة', 'title_en' => 'Web Developer & Programming Trainer',
                'bio_ar' => 'مطور Full Stack بخبرة 8 سنوات، درّب مئات الشباب على البرمجة وتطوير الويب.',
                'bio_en' => 'Full Stack developer with 8 years of experience, trained hundreds of youth in programming.',
                'is_featured' => true,
            ],
            [
                'name_ar' => 'نور الهدى عادل', 'name_en' => 'Nour Alhuda Adel',
                'title_ar' => 'مصممة جرافيك وهوية بصرية', 'title_en' => 'Graphic & Brand Identity Designer',
                'bio_ar' => 'مصممة محترفة متخصصة في الهوية البصرية وتصميم وسائل التواصل الاجتماعي.',
                'bio_en' => 'Professional designer specialized in brand identity and social media design.',
                'is_featured' => true,
            ],
            [
                'name_ar' => 'محمود سمير', 'name_en' => 'Mahmoud Samir',
                'title_ar' => 'خبير تسويق رقمي', 'title_en' => 'Digital Marketing Expert',
                'bio_ar' => 'خبير في إدارة الحملات الإعلانية والتسويق عبر منصات التواصل.',
                'bio_en' => 'Expert in ad campaigns management and social media marketing.',
                'is_featured' => true,
            ],
            [
                'name_ar' => 'آلاء يوسف', 'name_en' => 'Alaa Yousef',
                'title_ar' => 'مدربة ذكاء اصطناعي وإنتاجية', 'title_en' => 'AI & Productivity Trainer',
                'bio_ar' => 'متخصصة في توظيف أدوات الذكاء الاصطناعي لرفع الإنتاجية والتميز في سوق العمل.',
                'bio_en' => 'Specialized in leveraging AI tools to boost productivity and excel in the job market.',
                'is_featured' => true,
            ],
        ])->map(fn ($i) => Instructor::create($i));

        // Courses ---------------------------------------------------------
        $coursesData = [
            [
                'title_ar' => 'أساسيات تطوير الويب HTML & CSS', 'title_en' => 'Web Development Fundamentals: HTML & CSS',
                'slug' => 'web-fundamentals-html-css', 'category' => 0, 'instructor' => 0,
                'description_ar' => 'ابدأ رحلتك في عالم البرمجة وتعلم بناء صفحات ويب احترافية من الصفر باستخدام HTML5 و CSS3، مع مشاريع عملية حقيقية تُدرج في ملفك المهني.',
                'description_en' => 'Start your programming journey and learn to build professional web pages from scratch using HTML5 & CSS3, with real practical projects for your portfolio.',
                'requirements_ar' => "حاسوب أو لابتوب\nاتصال بالإنترنت\nلا تحتاج أي خبرة سابقة",
                'requirements_en' => "A computer or laptop\nInternet connection\nNo prior experience needed",
                'level' => 'beginner', 'duration_hours' => 20, 'price' => 0, 'is_featured' => true,
                'lessons' => [
                    ['مقدمة إلى تطوير الويب', 'Introduction to Web Development', 25, true],
                    ['بنية صفحة HTML', 'HTML Page Structure', 40, false],
                    ['العناصر والوسوم الأساسية', 'Essential Elements & Tags', 45, false],
                    ['مقدمة إلى CSS', 'Introduction to CSS', 35, false],
                    ['التنسيق والألوان والخطوط', 'Styling, Colors & Fonts', 50, false],
                    ['Flexbox و Grid', 'Flexbox & Grid', 55, false],
                    ['مشروع عملي: موقع شخصي', 'Project: Personal Website', 90, false],
                ],
            ],
            [
                'title_ar' => 'JavaScript للمبتدئين', 'title_en' => 'JavaScript for Beginners',
                'slug' => 'javascript-beginners', 'category' => 0, 'instructor' => 0,
                'description_ar' => 'تعلم لغة JavaScript من الأساسيات حتى بناء تطبيقات تفاعلية، الخطوة الثانية في طريقك لتصبح مطور ويب محترف.',
                'description_en' => 'Learn JavaScript from the basics to building interactive applications — your second step to becoming a professional web developer.',
                'requirements_ar' => 'معرفة أساسية بـ HTML و CSS', 'requirements_en' => 'Basic knowledge of HTML & CSS',
                'level' => 'intermediate', 'duration_hours' => 30, 'price' => 25, 'is_featured' => true,
                'lessons' => [
                    ['مقدمة إلى JavaScript', 'Introduction to JavaScript', 30, true],
                    ['المتغيرات وأنواع البيانات', 'Variables & Data Types', 45, false],
                    ['الشروط والحلقات', 'Conditions & Loops', 50, false],
                    ['الدوال', 'Functions', 45, false],
                    ['التعامل مع DOM', 'Working with the DOM', 60, false],
                    ['مشروع: تطبيق مهام تفاعلي', 'Project: Interactive To-Do App', 90, false],
                ],
            ],
            [
                'title_ar' => 'احتراف التصميم الجرافيكي', 'title_en' => 'Mastering Graphic Design',
                'slug' => 'graphic-design-mastery', 'category' => 1, 'instructor' => 1,
                'description_ar' => 'تعلم أسس التصميم الجرافيكي وبناء هوية بصرية متكاملة، من نظرية الألوان حتى تصميم منشورات السوشال ميديا الاحترافية.',
                'description_en' => 'Learn graphic design foundations and build complete brand identities, from color theory to professional social media designs.',
                'requirements_ar' => "حاسوب متوسط المواصفات\nشغف بالتصميم", 'requirements_en' => "A mid-range computer\nPassion for design",
                'level' => 'beginner', 'duration_hours' => 25, 'price' => 20, 'is_featured' => true,
                'lessons' => [
                    ['مدخل إلى عالم التصميم', 'Intro to the Design World', 30, true],
                    ['نظرية الألوان', 'Color Theory', 45, false],
                    ['الخطوط والتايبوغرافي', 'Fonts & Typography', 45, false],
                    ['أساسيات التكوين', 'Composition Basics', 50, false],
                    ['تصميم منشورات السوشال ميديا', 'Social Media Post Design', 60, false],
                    ['مشروع: هوية بصرية كاملة', 'Project: Full Brand Identity', 120, false],
                ],
            ],
            [
                'title_ar' => 'صناعة المحتوى والمونتاج الاحترافي', 'title_en' => 'Content Creation & Professional Editing',
                'slug' => 'content-creation-editing', 'category' => 2, 'instructor' => 1,
                'description_ar' => 'من الفكرة إلى الفيديو النهائي: تعلم كتابة المحتوى وتصويره ومونتاجه بأدوات بسيطة ومتاحة للجميع.',
                'description_en' => 'From idea to final video: learn to write, shoot and edit content with simple, accessible tools.',
                'requirements_ar' => 'هاتف ذكي فقط', 'requirements_en' => 'Just a smartphone',
                'level' => 'beginner', 'duration_hours' => 18, 'price' => 15, 'is_featured' => false,
                'lessons' => [
                    ['أساسيات صناعة المحتوى', 'Content Creation Basics', 35, true],
                    ['كتابة السيناريو', 'Script Writing', 40, false],
                    ['المونتاج بتطبيق CapCut', 'Editing with CapCut', 60, false],
                    ['مشروع: فيديو قصير احترافي', 'Project: Professional Short Video', 60, false],
                ],
            ],
            [
                'title_ar' => 'التصوير الاحترافي بالموبايل', 'title_en' => 'Professional Mobile Photography',
                'slug' => 'mobile-photography-pro', 'category' => 3, 'instructor' => 2,
                'description_ar' => 'حوّل هاتفك إلى كاميرا احترافية: قواعد التكوين، الإضاءة، والتعديل على الصور لصناعة محتوى بصري مميز.',
                'description_en' => 'Turn your phone into a professional camera: composition, lighting and photo editing for outstanding visual content.',
                'requirements_ar' => 'هاتف ذكي بكاميرا جيدة', 'requirements_en' => 'A smartphone with a decent camera',
                'level' => 'beginner', 'duration_hours' => 12, 'price' => 0, 'is_featured' => false,
                'lessons' => [
                    ['أساسيات التصوير', 'Photography Basics', 30, true],
                    ['قواعد التكوين', 'Composition Rules', 40, false],
                    ['الإضاءة الطبيعية', 'Natural Lighting', 40, false],
                    ['تعديل الصور بـ Lightroom Mobile', 'Editing with Lightroom Mobile', 50, false],
                ],
            ],
            [
                'title_ar' => 'التسويق الإلكتروني وإدارة الحملات', 'title_en' => 'Digital Marketing & Campaign Management',
                'slug' => 'digital-marketing-campaigns', 'category' => 4, 'instructor' => 2,
                'description_ar' => 'تعلم إدارة الحملات الإعلانية على فيسبوك وإنستغرام، واستراتيجيات النمو والوصول للعملاء وزيادة المبيعات.',
                'description_en' => 'Learn to manage Facebook & Instagram ad campaigns, growth strategies, customer reach and sales.',
                'requirements_ar' => 'معرفة أساسية بمنصات التواصل', 'requirements_en' => 'Basic familiarity with social platforms',
                'level' => 'intermediate', 'duration_hours' => 22, 'price' => 30, 'is_featured' => true,
                'lessons' => [
                    ['مدخل إلى التسويق الرقمي', 'Intro to Digital Marketing', 35, true],
                    ['بناء الاستراتيجية التسويقية', 'Building a Marketing Strategy', 50, false],
                    ['إعلانات فيسبوك وإنستغرام', 'Facebook & Instagram Ads', 70, false],
                    ['تحليل النتائج والتحسين', 'Analytics & Optimization', 45, false],
                ],
            ],
            [
                'title_ar' => 'الذكاء الاصطناعي لزيادة الإنتاجية', 'title_en' => 'AI for Productivity',
                'slug' => 'ai-productivity', 'category' => 5, 'instructor' => 3,
                'description_ar' => 'وظّف أدوات الذكاء الاصطناعي مثل ChatGPT وMidjourney في عملك ودراستك لرفع إنتاجيتك والتميّز في سوق العمل.',
                'description_en' => 'Leverage AI tools like ChatGPT and Midjourney in your work and studies to boost productivity and stand out.',
                'requirements_ar' => 'لا تحتاج خبرة تقنية سابقة', 'requirements_en' => 'No technical background required',
                'level' => 'beginner', 'duration_hours' => 15, 'price' => 20, 'is_featured' => true,
                'lessons' => [
                    ['ما هو الذكاء الاصطناعي؟', 'What is AI?', 30, true],
                    ['احتراف كتابة الأوامر Prompts', 'Mastering Prompts', 50, false],
                    ['أدوات AI للتصميم والمحتوى', 'AI Tools for Design & Content', 55, false],
                    ['مشروع: سير عمل متكامل بالـ AI', 'Project: Complete AI Workflow', 60, false],
                ],
            ],
            [
                'title_ar' => 'العمل الحر وبناء الملف المهني', 'title_en' => 'Freelancing & Building Your Portfolio',
                'slug' => 'freelancing-portfolio', 'category' => 6, 'instructor' => 0,
                'description_ar' => 'خطوتك الأولى نحو دخل مستقل: بناء ملف مهني قوي، والتسجيل في منصات العمل الحر، والحصول على أول عميل.',
                'description_en' => 'Your first step to independent income: build a strong portfolio, join freelance platforms, land your first client.',
                'requirements_ar' => 'امتلاك مهارة قابلة للتسويق', 'requirements_en' => 'A marketable skill',
                'level' => 'all', 'duration_hours' => 10, 'price' => 0, 'is_featured' => true,
                'lessons' => [
                    ['مدخل إلى العمل الحر', 'Intro to Freelancing', 30, true],
                    ['بناء الملف المهني', 'Building Your Portfolio', 45, false],
                    ['منصات العمل الحر', 'Freelance Platforms', 50, false],
                    ['التسعير والتفاوض مع العملاء', 'Pricing & Client Negotiation', 40, false],
                ],
            ],
            [
                'title_ar' => 'مهارات التواصل والقيادة', 'title_en' => 'Communication & Leadership Skills',
                'slug' => 'communication-leadership-skills', 'category' => 7, 'instructor' => 3,
                'description_ar' => 'طوّر مهاراتك الشخصية والمهنية: فن التواصل الفعال، العرض والتقديم، وقيادة فرق العمل.',
                'description_en' => 'Develop your personal and professional skills: effective communication, presentation, and team leadership.',
                'requirements_ar' => 'الرغبة في التطوير الذاتي', 'requirements_en' => 'A desire for self-development',
                'level' => 'all', 'duration_hours' => 8, 'price' => 0, 'is_featured' => false,
                'lessons' => [
                    ['أساسيات التواصل الفعال', 'Effective Communication Basics', 35, true],
                    ['مهارات العرض والتقديم', 'Presentation Skills', 45, false],
                    ['القيادة وإدارة الفريق', 'Leadership & Team Management', 50, false],
                ],
            ],
        ];

        $courses = collect();
        foreach ($coursesData as $c) {
            $course = Course::create([
                'title_ar' => $c['title_ar'], 'title_en' => $c['title_en'], 'slug' => $c['slug'],
                'description_ar' => $c['description_ar'], 'description_en' => $c['description_en'],
                'requirements_ar' => $c['requirements_ar'], 'requirements_en' => $c['requirements_en'],
                'price' => $c['price'],
                'category_id' => $categories[$c['category']]->id,
                'instructor_id' => $instructors[$c['instructor']]->id,
                'level' => $c['level'], 'duration_hours' => $c['duration_hours'],
                'is_featured' => $c['is_featured'], 'is_published' => true,
                'image' => 'images/courses/' . $c['slug'] . '.svg',
            ]);

            foreach ($c['lessons'] as $i => [$titleAr, $titleEn, $minutes, $free]) {
                Lesson::create([
                    'course_id' => $course->id,
                    'title_ar' => $titleAr, 'title_en' => $titleEn,
                    'duration_minutes' => $minutes, 'sort_order' => $i + 1,
                    'is_free_preview' => $free,
                    'video_url' => 'https://www.youtube.com/watch?v=ysz5S6PUM-U',
                ]);
            }

            $courses->push($course);
        }

        // Quiz example ----------------------------------------------------
        $quiz = Quiz::create([
            'course_id' => $courses[0]->id,
            'title_ar' => 'اختبار أساسيات HTML', 'title_en' => 'HTML Basics Quiz',
            'pass_score' => 60,
        ]);
        $quiz->questions()->createMany([
            [
                'question_ar' => 'ما هو الوسم الصحيح لأكبر عنوان في HTML؟',
                'question_en' => 'Which tag defines the largest heading in HTML?',
                'options_ar' => ['<h1>', '<h6>', '<head>', '<title>'],
                'options_en' => ['<h1>', '<h6>', '<head>', '<title>'],
                'correct_index' => 0,
            ],
            [
                'question_ar' => 'ماذا تعني CSS؟',
                'question_en' => 'What does CSS stand for?',
                'options_ar' => ['أوراق الأنماط المتتالية', 'لغة برمجة', 'قاعدة بيانات', 'نظام تشغيل'],
                'options_en' => ['Cascading Style Sheets', 'A programming language', 'A database', 'An operating system'],
                'correct_index' => 0,
            ],
            [
                'question_ar' => 'أي خاصية تغيّر لون النص في CSS؟',
                'question_en' => 'Which CSS property changes text color?',
                'options_ar' => ['color', 'background', 'font-size', 'margin'],
                'options_en' => ['color', 'background', 'font-size', 'margin'],
                'correct_index' => 0,
            ],
        ]);

        // Enrollments -----------------------------------------------------
        foreach ([$student, ...$students] as $u) {
            foreach ($courses->random(min(3, $courses->count())) as $course) {
                Enrollment::firstOrCreate(['user_id' => $u->id, 'course_id' => $course->id]);
            }
        }

        // Reviews ---------------------------------------------------------
        $reviewTexts = [
            ['rating' => 5, 'comment' => 'دورة رائعة غيّرت مساري المهني، الشرح عملي وبسيط. شكراً SkillUp!'],
            ['rating' => 5, 'comment' => 'أفضل تجربة تعليمية مررت بها، المدرب متمكن والمحتوى منظم.'],
            ['rating' => 4, 'comment' => 'محتوى مميز ومشاريع عملية حقيقية أضفتها لملفي المهني.'],
            ['rating' => 5, 'comment' => 'بفضل هذه الدورة حصلت على أول مشروع عمل حر لي!'],
        ];
        foreach ($reviewTexts as $i => $r) {
            Review::create([
                'user_id' => $students[$i % $students->count()]->id,
                'course_id' => $courses[$i % $courses->count()]->id,
                'rating' => $r['rating'], 'comment' => $r['comment'], 'is_approved' => true,
            ]);
        }

        // Testimonials ----------------------------------------------------
        Testimonial::insert([
            [
                'name_ar' => 'سارة أحمد', 'name_en' => 'Sara Ahmad',
                'role_ar' => 'خريجة دورة التصميم', 'role_en' => 'Design Course Graduate',
                'content_ar' => 'من داخل الخيمة تعلمت التصميم، واليوم أعمل بشكل حر وأساعد عائلتي. SkillUp غيّرت حياتي فعلاً.',
                'content_en' => 'From inside the tent I learned design, and today I freelance and support my family. SkillUp truly changed my life.',
                'is_active' => true, 'sort_order' => 1, 'image' => null, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name_ar' => 'يوسف علي', 'name_en' => 'Yousef Ali',
                'role_ar' => 'متدرب برمجة', 'role_en' => 'Programming Trainee',
                'content_ar' => 'كنت أضيع وقتي بلا هدف، والآن أبني مواقع ويب حقيقية وأخطط لمستقبلي المهني بثقة.',
                'content_en' => 'I used to waste my time aimlessly. Now I build real websites and plan my career with confidence.',
                'is_active' => true, 'sort_order' => 2, 'image' => null, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name_ar' => 'ليان محمود', 'name_en' => 'Layan Mahmoud',
                'role_ar' => 'صانعة محتوى', 'role_en' => 'Content Creator',
                'content_ar' => 'تعلمت المونتاج وصناعة المحتوى من هاتفي فقط، وبدأت أستقبل طلبات عمل من عملاء حقيقيين.',
                'content_en' => 'I learned editing and content creation using only my phone, and started receiving real client work.',
                'is_active' => true, 'sort_order' => 3, 'image' => null, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // FAQs ------------------------------------------------------------
        Faq::insert([
            [
                'question_ar' => 'هل الدورات مجانية؟', 'question_en' => 'Are the courses free?',
                'answer_ar' => 'العديد من دوراتنا مجانية بالكامل خصوصاً ضمن مبادرة "من الخيمة للمهارة"، وبعض الدورات المتقدمة برسوم رمزية لدعم استمرارية الأكاديمية.',
                'answer_en' => 'Many of our courses are completely free, especially within the "From Tent to Skill" initiative. Some advanced courses have a symbolic fee to support the academy.',
                'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'question_ar' => 'كيف أحصل على شهادة؟', 'question_en' => 'How do I get a certificate?',
                'answer_ar' => 'بعد إتمام جميع دروس الدورة واجتياز الاختبارات، تصدر لك الأكاديمية شهادة موثقة برمز QR يمكن التحقق منها إلكترونياً.',
                'answer_en' => 'After completing all lessons and passing the quizzes, the academy issues you a QR-verified certificate that can be validated online.',
                'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'question_ar' => 'هل أحتاج خبرة سابقة للتسجيل؟', 'question_en' => 'Do I need prior experience?',
                'answer_ar' => 'لا، معظم دوراتنا مصممة للمبتدئين وتبدأ من الصفر خطوة بخطوة.',
                'answer_en' => 'No. Most of our courses are designed for beginners and start from zero, step by step.',
                'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'question_ar' => 'كيف أتحقق من صحة شهادة؟', 'question_en' => 'How can I verify a certificate?',
                'answer_ar' => 'من صفحة "التحقق من الشهادة" أدخل رقم الشهادة أو امسح رمز QR المطبوع عليها، وستظهر لك بياناتها كاملة فوراً.',
                'answer_en' => 'From the "Verify Certificate" page, enter the certificate ID or scan its QR code, and its full details will appear instantly.',
                'sort_order' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'question_ar' => 'هل يمكنني التعلم من هاتفي فقط؟', 'question_en' => 'Can I learn using only my phone?',
                'answer_ar' => 'نعم! منصتنا متجاوبة بالكامل مع الجوال، والعديد من الدورات مثل التصوير وصناعة المحتوى مصممة لتعتمد على الهاتف فقط.',
                'answer_en' => 'Yes! Our platform is fully mobile-friendly, and many courses like photography and content creation are designed around the phone.',
                'sort_order' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // Settings (content from the SkillUp document) --------------------
        $settings = [
            'academy_name_ar' => 'SkillUp Training & Development',
            'academy_name_en' => 'SkillUp Training & Development',
            'cert_company_ar' => 'SkillUp Training & Development',
            'cert_company_en' => 'SkillUp Training & Development',
            'cert_tagline_en' => 'Training & Skills Development',
            'cert_ceo_name' => 'م. إبراهيم بدر',
            'cert_ceo_title_ar' => 'المدير التنفيذي',
            'cert_ceo_title_en' => 'Chief Executive Officer',
            'tagline_ar' => 'من الخيمة إلى المهارة… ومن المهارة إلى المستقبل',
            'tagline_en' => 'From the tent to the skill… and from the skill to the future',
            'about_ar' => 'بدأت فكرة SkillUp Training & Development من مجموعة شباب آمنوا بأن المهارة يمكن أن تفتح أبواباً جديدة للشباب في ظل الظروف الصعبة. نقدم تدريبات عملية تساعد الشباب على تطوير أنفسهم والاستعداد لسوق العمل، ونصنع بيئة آمنة وداعمة ومحفّزة تساعدك على اكتشاف نفسك وتطوير قدراتك خطوة بخطوة.',
            'about_en' => 'SkillUp Training & Development started with a group of young people who believed that skills can open new doors for youth in difficult circumstances. We provide practical training that helps young people develop themselves and prepare for the job market, in a safe, supportive and motivating environment.',
            'vision_ar' => 'أن تكون SkillUp Training & Development منصةً رائدة لتطوير المهارات ومصدر إلهام لكل شخص يسعى للتقدم، حيث تتحوّل الأفكار إلى إنجازات والطموح إلى واقع — وأن نصنع جيلاً قادراً على كسر الظروف الصعبة بالعلم والمهارة، وتحويل الخيام من مكان انتظار إلى نقطة انطلاق نحو المستقبل.',
            'vision_en' => 'To be a leading skills-development platform and a source of inspiration for everyone striving for progress — turning ideas into achievements and ambition into reality, building a generation able to break hard circumstances with knowledge and skill.',
            'mission_ar' => 'تمكين الشباب من خلال التعلم العملي والتجربة، وبناء جيل واعٍ قادر على مواكبة التطور وصناعة الفرص بنفسه. نربط بين المعرفة والتطبيق لإيصال التعليم والمهارات الحديثة لكل شاب وشابة — خصوصاً في المناطق المهمشة ومراكز الإيواء.',
            'mission_en' => 'Empowering youth through practical learning and experience, building an aware generation able to keep pace with development and create its own opportunities — especially in marginalized areas and shelters.',
            'primary_color' => '#186A60',
            'secondary_color' => '#DFA92C',
            'contact_email' => 'info@skillup.ps',
            'contact_phone' => '+970594148171',
            'contact_address_ar' => 'غزة، فلسطين',
            'contact_address_en' => 'Gaza, Palestine',
            'facebook' => 'https://facebook.com/skillupacademy',
            'instagram' => 'https://instagram.com/skillupacademy',
            'whatsapp' => 'https://wa.me/970594148171',
            'telegram' => '',
            'youtube' => '',
            'linkedin' => '',
            'logo' => 'images/logo.svg',
        ];
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Certificates ----------------------------------------------------
        $certData = [
            ['user' => $student, 'course' => $courses[0]],
            ['user' => $students[0], 'course' => $courses[2]],
            ['user' => $students[1], 'course' => $courses[7]],
        ];
        foreach ($certData as $c) {
            $certificate = Certificate::create([
                'certificate_number' => Certificate::generateNumber(),
                'user_id' => $c['user']->id,
                'student_name' => $c['user']->name,
                'course_id' => $c['course']->id,
                'course_name' => $c['course']->title_ar,
                'instructor_name' => $c['course']->instructor?->name_ar,
                'issue_date' => now()->subDays(rand(5, 60)),
                'status' => 'valid',
            ]);

            try {
                $certificate->update([
                    'qr_path' => QrCodeService::generateForCertificate($certificate->certificate_number),
                ]);
            } catch (\Throwable $e) {
                // QR generation must not break seeding
            }
        }
    }
}
