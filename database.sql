-- Veterinary Clinic – DQTEST LLC
-- Import with phpMyAdmin or: mysql -u root < database.sql
-- On shared hosting, create the database in the panel first, then remove the CREATE DATABASE and USE lines if the host forbids them.

CREATE DATABASE IF NOT EXISTS dqtest_vet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dqtest_vet;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS rate_limits;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS blog_categories;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS service_categories;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE service_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL UNIQUE,
    name_en VARCHAR(160) NOT NULL,
    name_ar VARCHAR(160) NOT NULL,
    description_en TEXT NULL,
    description_ar TEXT NULL,
    icon VARCHAR(64) NOT NULL DEFAULT 'bi-heart-pulse',
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    slug VARCHAR(140) NOT NULL UNIQUE,
    title_en VARCHAR(200) NOT NULL,
    title_ar VARCHAR(200) NOT NULL,
    summary_en VARCHAR(500) NOT NULL,
    summary_ar VARCHAR(500) NOT NULL,
    content_en MEDIUMTEXT NOT NULL,
    content_ar MEDIUMTEXT NOT NULL,
    icon VARCHAR(64) NOT NULL DEFAULT 'bi-heart-pulse',
    image VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_services_category FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL UNIQUE,
    name_en VARCHAR(160) NOT NULL,
    name_ar VARCHAR(160) NOT NULL,
    icon VARCHAR(64) NOT NULL DEFAULT 'bi-journal-text',
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    title_en VARCHAR(220) NOT NULL,
    title_ar VARCHAR(220) NOT NULL,
    excerpt_en VARCHAR(500) NOT NULL,
    excerpt_ar VARCHAR(500) NOT NULL,
    content_en MEDIUMTEXT NOT NULL,
    content_ar MEDIUMTEXT NOT NULL,
    image VARCHAR(255) NULL,
    author VARCHAR(120) NOT NULL DEFAULT 'DQTEST Clinic',
    is_published TINYINT(1) NOT NULL DEFAULT 0,
    published_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_category FOREIGN KEY (category_id) REFERENCES blog_categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    email VARCHAR(190) NOT NULL,
    animal_type VARCHAR(40) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new','confirmed','done') NOT NULL DEFAULT 'new',
    lang CHAR(2) NOT NULL DEFAULT 'en',
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_messages_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    animal_type VARCHAR(40) NOT NULL,
    service_id INT UNSIGNED NULL,
    service_label VARCHAR(220) NOT NULL,
    preferred_date DATE NOT NULL,
    notes TEXT NULL,
    status ENUM('new','confirmed','done') NOT NULL DEFAULT 'new',
    lang CHAR(2) NOT NULL DEFAULT 'en',
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_appt_status (status, preferred_date),
    CONSTRAINT fk_appt_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(80) NOT NULL UNIQUE,
    value_en TEXT NULL,
    value_ar TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rate_limits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    form_key VARCHAR(40) NOT NULL,
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_rate (ip_address, form_key, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default staff login: admin / ChangeMe!2026  — change this immediately.
INSERT INTO admins (username, password_hash, name, email) VALUES (
    'admin',
    '$2y$10$LLz0rKN6xTJwFVF2notUuuuvlqS4cSts4Cg1qOXO/p2cOpCk40zo.',
    'Clinic manager',
    'admin@dqtest-vet.example'
);

INSERT INTO service_categories (slug, name_en, name_ar, description_en, description_ar, icon, sort_order) VALUES
('companion', 'Companion animals', 'الحيوانات الأليفة',
 'Cats, dogs, and birds seen at the clinic. Bring a carrier if you can.',
 'قطط وكلاب وطيور تُعاين في العيادة. أحضر حاملاً إن استطعت.',
 'bi-heart', 1),
('livestock', 'Livestock', 'الماشية',
 'Camels, goats, sheep, and horses. Some visits are here, many are on the farm.',
 'إبل وماعز وضأن وخيل. بعض الزيارات هنا، وكثير منها في المزرعة.',
 'bi-moon', 2);

INSERT INTO blog_categories (slug, name_en, name_ar, icon, sort_order) VALUES
('pet-care', 'Pet Care', 'رعاية الحيوانات الأليفة', 'bi-heart', 1),
('livestock-care', 'Livestock Care', 'رعاية الماشية', 'bi-brightness-high', 2),
('prevention', 'Prevention Tips', 'نصائح الوقاية', 'bi-shield-check', 3),
('clinic-news', 'Clinic News', 'أخبار العيادة', 'bi-newspaper', 4);


INSERT INTO services (category_id, slug, title_en, title_ar, summary_en, summary_ar, content_en, content_ar, icon, sort_order, is_active) VALUES
(1, 'vaccination', 'Vaccination', 'التطعيم', 'Core vaccines for cats, dogs, and birds, timed to age and to life in Al Buraymi.', 'تطعيمات أساسية للقطط والكلاب والطيور، في وقت يناسب العمر والحياة في البريمي.', '<p>A young animal needs a short series, then calm yearly reminders. We choose what belongs in the plan for a flat in town, a courtyard, or a house that also keeps livestock.</p><p>You leave with the date of the next dose written down, and a note you can show another clinic if you travel.</p><ul><li>Puppies, kittens, and young birds</li><li>Boosters for adult animals</li><li>Advice when a dose was missed</li></ul>', '<p>الحيوان الصغير يحتاج سلسلة قصيرة، ثم تذكيراً هادئاً كل عام. نختار ما يناسب شقة في المدينة أو بيتاً فيه ماشية أيضاً.</p><p>تخرج ومعك موعد الجرعة القادمة مكتوباً، وورقة تستطيع إبرازها إذا سافرت إلى عيادة أخرى.</p><ul><li>جراء وقطط صغيرة وطيور يافعة</li><li>جرعات داعمة للبالغين</li><li>ماذا نفعل إذا فاتت جرعة</li></ul>', 'bi-shield-plus', 1, 1),
(1, 'wellness-check-ups', 'Wellness check-ups', 'الفحص الدوري', 'An unhurried look at weight, teeth, skin, and the questions you have been saving up.', 'نظرة متأنية على الوزن والأسنان والجلد، وعلى الأسئلة التي أجّلتها.', '<p>Most illness starts quietly. A check-up is the visit where we listen, examine, and decide what can wait and what should not.</p><p>Bring any medicine the animal is already on, and a fresh sample of stool if you have noticed worms or a change in the litter.</p><ul><li>Weight and body condition</li><li>Heart, lungs, eyes, ears, and skin</li><li>A plan you can explain at home</li></ul>', '<p>أكثر المرض يبدأ هادئاً. الفحص هو الزيارة التي نسمع فيها ونعاين ونقرر ما يمكن تأجيله وما لا ينبغي.</p><p>أحضر أي دواء يتناوله الحيوان، وعينة براز حديثة إذا لاحظت ديداناً أو تغيّراً في صندوق الرمل.</p><ul><li>الوزن وحالة الجسم</li><li>القلب والرئتان والعين والأذن والجلد</li><li>خطة تستطيع شرحها في البيت</li></ul>', 'bi-clipboard2-pulse', 2, 1),
(1, 'surgery', 'Surgery', 'الجراحة', 'Planned operations, from neutering to wound repair, with clear fasting and recovery notes.', 'عمليات مرتبة، من التعقيم إلى إصلاح الجروح، مع تعليمات واضحة للصيام وللعناية بعد العملية.', '<p>We only book surgery after you understand why it is being offered and what the day will look like. You will know when to stop food, when to arrive, and who to call afterwards.</p><p>Emergency surgery is a different path. Call the emergency line and we will tell you whether to come straight in.</p><ul><li>Neutering and spaying</li><li>Wound and lump care</li><li>Written recovery instructions</li></ul>', '<p>لا نحجز عملية قبل أن تفهم لماذا تُعرض عليك وكيف سيكون يومها. ستعرف متى يتوقف الأكل، ومتى تصل، ومن تتصل به بعد ذلك.</p><p>جراحة الطوارئ طريق آخر. اتصل بخط الطوارئ ونخبرك إن كان الحضور فوراً هو الصحيح.</p><ul><li>التعقيم والإخصاء</li><li>العناية بالجروح والكتل</li><li>تعليمات مكتوبة بعد العملية</li></ul>', 'bi-bandaid', 3, 1),
(1, 'dental-care', 'Dental care', 'العناية بالأسنان', 'Bad breath and sore gums are common, and they are easier to treat before eating becomes painful.', 'رائحة الفم واللثة المؤلمة شائعتان، وعلاجهما أسهل قبل أن يصير الأكل مؤلماً.', '<p>We look in the mouth at ordinary check-ups. If tartar or a broken tooth needs more than a glance, we explain whether a cleaning under anaesthesia is the kind thing to do.</p><p>Home care is part of the visit: what to try, and what to stop if the animal hates it.</p><ul><li>Checks during wellness visits</li><li>Cleaning and extractions when needed</li><li>Practical home-care advice</li></ul>', '<p>ننظر في الفم أثناء الفحص العادي. إذا احتاج الجير أو السن المكسور أكثر من نظرة، نشرح إن كان التنظيف تحت التخدير هو الأرفق.</p><p>العناية في البيت جزء من الزيارة: ماذا تجرب، وماذا تتوقف عنه إذا رفضه الحيوان.</p><ul><li>فحص الفم ضمن الزيارة الدورية</li><li>تنظيف وخلع عند الحاجة</li><li>نصيحة عملية للعناية في البيت</li></ul>', 'bi-emoji-smile', 4, 1),
(1, 'grooming-advice', 'Grooming advice', 'نصائح العناية بالمظهر', 'Coat, nails, ears, and skin, especially when heat and dust are part of every week.', 'الوبر والأظافر والأذن والجلد، خاصة حين يكون الحر والغبار جزءاً من كل أسبوع.', '<p>This clinic does not run a grooming parlour. We do help you tell a dirty coat from a skin problem, and we show a safe way to trim nails without a struggle.</p><p>If a mat is hiding a wound, or a bird’s beak or feathers look wrong, that is a medical visit, not a cosmetic one.</p><ul><li>Coat and skin checks</li><li>Nail and ear guidance</li><li>When to stop and book a vet instead</li></ul>', '<p>ليست العيادة صالون عناية. لكننا نساعدك أن تفرّق بين الوبر المتسخ ومشكلة الجلد، ونريك طريقة آمنة لقص الأظافر بلا صراع.</p><p>إذا أخفى التشابك جرحاً، أو بدا منقار الطائر أو ريشه غير سليم، فهذه زيارة طبية لا تجميلية.</p><ul><li>فحص الوبر والجلد</li><li>إرشاد للأظافر والأذن</li><li>متى تتوقف وتحجز عند الطبيب</li></ul>', 'bi-scissors', 5, 1),
(1, 'emergency-care', 'Emergency care', 'رعاية الطوارئ', 'For bleeding, breathing trouble, collapse, heat stroke, poisoning, or an animal that cannot stand.', 'للنزيف وضيق التنفس والانهيار وضربة الحر والتسمم، أو لحيوان لا يستطيع الوقوف.', '<p>Call the emergency number before you travel if you can. Tell us the species, what happened, and whether the animal is breathing. We will tell you what to do in the car.</p><p>Do not give human pain medicine. Many of the tablets in a household cupboard are dangerous to cats and dogs.</p><ul><li>Phone advice while you are on the way</li><li>Stabilising care at the clinic</li><li>A clear next step before you leave</li></ul>', '<p>اتصل برقم الطوارئ قبل أن تتحرك إن استطعت. اذكر نوع الحيوان وما حدث وهل يتنفس. نخبرك ماذا تفعل في الطريق.</p><p>لا تعطِ مسكّن ألم مخصصاً للإنسان. كثير من أقراص البيت خطر على القطط والكلاب.</p><ul><li>إرشاد هاتفي وأنت في الطريق</li><li>إسعاف مبدئي في العيادة</li><li>خطوة تالية واضحة قبل أن تغادر</li></ul>', 'bi-lightning-charge', 6, 1),
(2, 'herd-health', 'Herd health programs', 'برامج صحة القطيع', 'A year plan for camels, goats, sheep, or horses, built around your numbers and your calendar.', 'خطة لسنة للإبل أو الماعز أو الضأن أو الخيل، مبنية على أعدادك وعلى رزنامتك.', '<p>A herd program is a conversation, not a poster. We ask how many animals you keep, where they graze, and which losses you still remember.</p><p>You get a short written plan: vaccines, parasite timing, and the signs that should make you call before the next scheduled visit.</p><ul><li>A plan matched to your animals</li><li>Written dates, not a vague promise</li><li>Room to adjust after a hard season</li></ul>', '<p>برنامج القطيع حديث، لا ملصق. نسأل كم حيواناً ترعى، وأين يرعون، وأي خسائر ما زلت تذكرها.</p><p>تأخذ خطة قصيرة مكتوبة: التطعيم، وتوقيت الطفيليات، والعلامات التي تستدعي الاتصال قبل الزيارة التالية.</p><ul><li>خطة تناسب حيواناتك</li><li>مواعيد مكتوبة لا وعد عام</li><li>مجال للتعديل بعد موسم صعب</li></ul>', 'bi-diagram-3', 1, 1),
(2, 'vaccination-campaigns', 'Vaccination campaigns', 'حملات التطعيم', 'Organised vaccine days for groups of animals, at the clinic or on the farm.', 'أيام تطعيم منظمة لمجموعات من الحيوانات، في العيادة أو في المزرعة.', '<p>Campaign days work when the animals are gathered, shaded, and identified. We help you plan the handling so the work is quiet and the records are complete.</p><p>Tell us the ages and whether any animal is pregnant, newly arrived, or already ill. Those three facts change the plan.</p><ul><li>Clinic days or farm days</li><li>Records you can keep with the herd book</li><li>Advice for animals that should wait</li></ul>', '<p>ينجح يوم الحملة حين تجتمع الحيوانات في الظل وتكون معروفة. نساعدك على ترتيب المسك حتى يبقى العمل هادئاً والسجل كاملاً.</p><p>أخبرنا بالأعمار وإن كانت هناك حامل أو وافدة حديثاً أو مريضة. هذه الثلاث تغيّر الخطة.</p><ul><li>يوم في العيادة أو في المزرعة</li><li>سجل تستطيع إبقاؤه مع دفتر الحلال</li><li>نصيحة للحيوانات التي ينبغي أن تنتظر</li></ul>', 'bi-megaphone', 2, 1),
(2, 'farm-visits', 'On-farm visits', 'الزيارات الميدانية', 'We come to the animals when transport would stress them or when the whole group needs to be seen.', 'نأتي إلى الحيوانات حين يرهقها النقل، أو حين تحتاج المجموعة كلها إلى معاينة.', '<p>Book a visit with the location, the species, and a rough count. If the track is hard to find, a WhatsApp pin saves everyone time.</p><p>Farm work is still proper veterinary work: examination, treatment where it is right, and notes the family can follow after we leave.</p><ul><li>Camels, goats, sheep, and horses</li><li>Handling advice for the people who will help</li><li>A written summary after the visit</li></ul>', '<p>احجز الزيارة مع الموقع ونوع الحيوان وعدد تقريبي. إذا كان الدرب صعب الوصف، فدبوس الموقع على واتساب يوفّر الوقت.</p><p>العمل في المزرعة عمل بيطري حقيقي: فحص، وعلاج حين يكون هو الصواب، وملاحظات تستطيع العائلة اتباعها بعد مغادرتنا.</p><ul><li>إبل وماعز وضأن وخيل</li><li>إرشاد لمن سيساعد في المسك</li><li>ملخص مكتوب بعد الزيارة</li></ul>', 'bi-truck', 3, 1),
(2, 'parasite-control', 'Parasite control', 'مكافحة الطفيليات', 'Worms, ticks, and flies, timed to the seasons of Al Buraimi rather than to a foreign chart.', 'ديدان وقراد وذباب، في مواعيد تناسب مواسم البريمي لا جدولاً من بلد آخر.', '<p>Treating every month “just in case” wastes medicine and can hide a bigger problem. We look at body condition, dung, and the grazing pattern, then we choose a product and a gap that fit.</p><p>New animals should be separated until you know what they brought with them.</p><ul><li>Seasonal plans for grazing animals</li><li>Checks before you dose the whole herd</li><li>Quarantine advice for new arrivals</li></ul>', '<p>العلاج كل شهر «للاحتياط» يهدِر الدواء وقد يخفي مشكلة أكبر. ننظر إلى حالة الجسم والروث ونمط الرعي، ثم نختار المستحضر والفترة المناسبة.</p><p>افصل الحيوانات الجديدة حتى تعرف ماذا حملت معها.</p><ul><li>خطط موسمية لحيوانات الرعي</li><li>فحص قبل علاج القطيع كله</li><li>نصيحة لعزل الوافد الجديد</li></ul>', 'bi-bug', 4, 1),
(2, 'reproductive-care', 'Reproductive care', 'الرعاية التناسلية', 'Fertility questions, pregnancy checks, and trouble at birth, handled without rushing the animal.', 'أسئلة الخصوبة وفحص الحمل وعسر الولادة، بتعامل لا يستعجل الحيوان.', '<p>Tell us the breeding dates you actually know, not the ones you hope are right. An honest history is more useful than a perfect one.</p><p>For a birth that has stopped progressing, call before the afternoon becomes the night. Early help is kinder.</p><ul><li>Pregnancy checks</li><li>Fertility advice for camels and small ruminants</li><li>Help when labour is not progressing</li></ul>', '<p>أخبرنا بمواعيد التلقيح التي تعرفها فعلاً، لا التي ترجو أن تكون صحيحة. التاريخ الصادق أنفع من التاريخ المثالي.</p><p>إذا توقفت الولادة عن التقدّم، اتصل قبل أن يصير العصر ليلاً. المساعدة المبكرة أرفق.</p><ul><li>فحص الحمل</li><li>نصيحة خصوبة للإبل والمجترات الصغيرة</li><li>مساعدة حين لا تتقدم الولادة</li></ul>', 'bi-heart', 5, 1),
(2, 'export-certificates', 'Travel and export certificates', 'شهادات السفر والتصدير', 'Health papers for animals that need to move, prepared around the rules of the journey.', 'أوراق صحية للحيوانات التي تحتاج إلى الانتقال، تُجهَّز وفق متطلبات الرحلة.', '<p>Certificates are not a same-hour favour. Testing, identification, and official timing all have to line up. Contact us before you book transport.</p><p>Bring any old papers, the animal’s identification, and the destination requirements if you already have them. We will tell you honestly if a date is too tight.</p><ul><li>Pre-travel health examinations</li><li>Help understanding destination rules</li><li>Time built in for tests, not a last-minute stamp</li></ul>', '<p>الشهادة ليست خدمة تُنجز في الساعة نفسها. الفحص والتعريف والمواعيد الرسمية يجب أن تتوافق. كلّمنا قبل أن تحجز النقل.</p><p>أحضر الأوراق القديمة وتعريف الحيوان ومتطلبات الوجهة إن كانت معك. نقول لك بصراحة إذا كان الموعد ضيقاً.</p><ul><li>فحص صحي قبل السفر</li><li>مساعدة على فهم متطلبات الوجهة</li><li>وقت محسوب للفحوصات لا ختم في آخر لحظة</li></ul>', 'bi-file-earmark-medical', 6, 1);

INSERT INTO blog_posts (category_id, slug, title_en, title_ar, excerpt_en, excerpt_ar, content_en, content_ar, author, is_published, published_at) VALUES
(1, 'first-vaccines-for-a-kitten', 'First vaccines for a new kitten', 'التطعيمات الأولى للقطّة الصغيرة', 'A simple order for the first months, so you are not guessing between visits.', 'ترتيب بسيط للأشهر الأولى، حتى لا تخمّن بين الزيارات.', '<p>Bring a kitten in once she is eating well and the journey will not exhaust her. We start the core vaccines, talk about worms, and show you how to make the carrier a less frightening object.</p><p>Keep her away from unknown cats until the series is finished. A balcony visit can wait.</p><ul><li>Ask what the next date is before you leave</li><li>Write it where the whole family will see it</li><li>Call us if she seems flat the day after a vaccine</li></ul>', '<p>أحضر القطة الصغيرة حين يكتمل أكلها ولا يرهقها الطريق. نبدأ التطعيم الأساسي، ونتحدث عن الديدان، ونريك كيف يصير الحامل أقل إخافة.</p><p>أبعدها عن القطط المجهولة حتى تكتمل السلسلة. زيارة الشرفة تستطيع الانتظار.</p><ul><li>اسأل عن الموعد التالي قبل أن تغادر</li><li>اكتبه حيث تراه العائلة كلها</li><li>اتصل بنا إذا خملت في اليوم التالي للتطعيم</li></ul>', 'DQTEST Clinic', 1, '2026-03-12 09:00:00'),
(1, 'dogs-and-the-buraymi-heat', 'Dogs and the heat in Al Buraymi', 'الكلاب وحر البريمي', 'Pavement, midday walks, and the signs that a dog needs shade now, not later.', 'الأسفلت ومشي الظهيرة والعلامات التي تعني أن الكلب يحتاج الظل الآن لا بعد قليل.', '<p>A dog will keep walking to please you long after the ground is too hot for his pads. Test the pavement with the back of your hand. If you cannot hold it there, he should not walk on it.</p><p>Water, shade, and a cooler hour do more than any summer slogan. Flat-faced dogs and thick coats need an earlier retreat indoors.</p><ul><li>Walk at the edges of the day</li><li>Never leave a dog in a parked car</li><li>Call us for heavy panting that does not settle in the shade</li></ul>', '<p>الكلب يواصل المشي إرضاءً لك بعد أن تصير الأرض أحرّ مما تحتمله قوائمه. جرّب الإسفلت بظهر يدك. إذا لم تستطع إبقاؤها، فلا ينبغي أن يمشي عليه.</p><p>الماء والظل والساعة الأبرد أنفع من أي شعار صيفي. الكلاب قصيرة الوجه وسميكة الوبر تحتاج إلى الدخول أبكر.</p><ul><li>تمشَّ في طرفي النهار</li><li>لا تترك كلباً في سيارة واقفة</li><li>اتصل بنا إذا لاهث بقوة ولم يهدأ في الظل</li></ul>', 'DQTEST Clinic', 1, '2026-05-04 09:00:00'),
(2, 'a-calm-camel-vaccine-day', 'A calm day for camel vaccines', 'يوم هادئ لتطعيم الإبل', 'How to set up the yard so the animals are handled once, not three times.', 'كيف تُجهّز الحوش حتى تُمسك الحيوانات مرة لا ثلاثاً.', '<p>Shade, a clear lane, and enough people who already know the camels matter more than speed. We would rather finish late and quiet than early and rough.</p><p>Have identification ready. A vaccine without a name in the book is a dose you cannot trust next year.</p><ul><li>Gather before we arrive, not after</li><li>Separate anything lame, pregnant and close to term, or off its feed</li><li>Keep the written list with the herd book</li></ul>', '<p>الظل وممر واضح وعدد كافٍ ممن يعرفون الإبل أهم من السرعة. نفضّل أن ننتهي متأخرين وهادئين على أن ننتهي باكراً بخشونة.</p><p>جهّز التعريف. تطعيم بلا اسم في الدفتر جرعة لا تُؤتمن في العام القادم.</p><ul><li>اجمع الحيوانات قبل وصولنا لا بعده</li><li>افصل ما يعرج أو يقترب من الولادة أو انقطع أكله</li><li>أبقِ القائمة مع دفتر الحلال</li></ul>', 'DQTEST Clinic', 1, '2026-06-18 09:00:00'),
(2, 'parasites-in-goats-and-sheep', 'Parasites in goats and sheep', 'طفيليات الماعز والضأن', 'Thin animals are not always hungry animals. Sometimes the grass is not the problem.', 'الحيوان النحيف ليس دائماً حيواناً جائعاً. أحياناً لا يكون العشب هو المشكلة.', '<p>Before you dose every animal in the pen, look at which ones are actually losing condition, check under tails, and tell us about the last product you used. Repeating the same bottle all year is how worms learn to ignore it.</p><p>New goats from a market should stand apart until they have been looked at.</p><ul><li>Body condition tells you more than the bag of feed</li><li>Bring a dung sample if you can</li><li>Ask us before you change products</li></ul>', '<p>قبل أن تعالج كل حيوان في الحظيرة، انظر من الذي يخسر حالته فعلاً، وافحص تحت الذيل، وأخبرنا بآخر مستحضر استخدمته. تكرار القارورة نفسها طوال السنة هو كيف تتعلم الديدان أن تتجاهلها.</p><p>الماعز الجديد من السوق ينبغي أن يقف بمعزل حتى يُعاين.</p><ul><li>حالة الجسم أبلغ من كيس العلف</li><li>أحضر عينة روث إن استطعت</li><li>اسألنا قبل أن تغيّر المستحضر</li></ul>', 'DQTEST Clinic', 1, '2026-07-09 09:00:00'),
(3, 'prevention-costs-less', 'Prevention costs less than a crisis', 'الوقاية أهون من الأزمة', 'The bill you can plan for is kinder than the one that arrives at midnight.', 'الفاتورة التي ترتّبها أرفق من تلك التي تصل في منتصف الليل.', '<p>A vaccine, a dental look, or a herd plan is ordinary on purpose. Ordinary care is how we keep the emergency line for animals that truly need it.</p><p>If money is tight, say so. We would rather plan the essential step this month than pretend every option is equal.</p><ul><li>Book the next date before you forget it</li><li>Keep papers in one envelope</li><li>Ask which single step matters most</li></ul>', '<p>التطعيم ونظرة الأسنان وخطة القطيع أمور عادية عن قصد. العناية العادية هي ما يُبقي خط الطوارئ للحيوانات التي تحتاجه حقاً.</p><p>إذا كان المال ضيقاً فقل ذلك. نفضّل أن نرتب الخطوة الضرورية هذا الشهر على أن نتظاهر أن كل الخيارات سواء.</p><ul><li>احجز الموعد التالي قبل أن تنساه</li><li>اجمع الأوراق في ظرف واحد</li><li>اسأل أي خطوة واحدة هي الأهم</li></ul>', 'DQTEST Clinic', 1, '2026-04-02 09:00:00'),
(3, 'early-warning-signs', 'Early signs worth a phone call', 'علامات مبكرة تستحق اتصالاً', 'You know your animal. These are the changes that should not wait for “let us see tomorrow”.', 'أنت أعرف بحيوانك. هذه تغيّرات لا تنتظر «نرى غداً».', '<p>Call the same day for breathing that looks hard, gums that are pale or blue, a belly that swells quickly, bleeding, collapse, or an animal that cannot get up. For livestock, one animal off its feed may be the first of several.</p><p>You do not need the perfect words. Species, age, and what changed today are enough to start.</p><ul><li>Hard breathing or collapse</li><li>Not eating, in a animal that always eats</li><li>Straining without producing a birth, urine, or stool</li></ul>', '<p>اتصل في اليوم نفسه إذا صار التنفس صعباً، أو كانت اللثة شاحبة أو زرقاء، أو انتفخ البطن بسرعة، أو حدث نزيف أو انهيار، أو عجز الحيوان عن النهوض. في الماشية قد يكون حيوان واحد انقطع أكله أول مجموعة.</p><p>لا تحتاج الكلمات المثالية. النوع والعمر وما تغيّر اليوم يكفي للبداية.</p><ul><li>تنفس صعب أو انهيار</li><li>انقطاع الأكل عند حيوان كان يأكل</li><li>محاولة بلا ولادة أو بول أو روث</li></ul>', 'DQTEST Clinic', 1, '2026-08-01 09:00:00'),
(4, 'what-to-bring', 'What to bring to the clinic', 'ماذا تحضر إلى العيادة', 'A short list so the visit is about the animal, not about a forgotten paper.', 'قائمة قصيرة حتى تكون الزيارة عن الحيوان لا عن ورقة نُسيت.', '<p>A carrier or a secure lead, any old vaccine card, and the name of medicines you already give. If a child is coming, tell them we will explain before we touch.</p><p>For a farm visit, have shade, water for washing hands, and someone who can handle the animals beside us.</p><ul><li>Identification and old records</li><li>A list of medicines and doses</li><li>Your questions, written if you like</li></ul>', '<p>حامل أو مقود آمن، وأي بطاقة تطعيم قديمة، واسم الأدوية التي تعطيها أصلاً. إذا كان طفل قادماً، قل له إننا نشرح قبل أن نلمس.</p><p>في زيارة المزرعة جهّز الظل وماء غسل اليدين وشخصاً يستطيع مسك الحيوانات إلى جانبنا.</p><ul><li>التعريف والسجلات القديمة</li><li>قائمة الأدوية والجرعات</li><li>أسئلتك، مكتوبة إن أحببت</li></ul>', 'DQTEST Clinic', 1, '2026-02-10 09:00:00'),
(4, 'how-the-emergency-line-works', 'How the emergency line works', 'كيف يعمل خط الطوارئ', 'The emergency number is for animals in trouble. Everything else can be a message.', 'رقم الطوارئ للحيوانات التي في ضيق. ما عدا ذلك يمكن أن يكون رسالة.', '<p>If an animal is bleeding, struggling to breathe, collapsed, poisoned, or unable to stand, call. WhatsApp is perfect for photos of a skin lump or for moving an appointment. It is the wrong tool when you need a voice now.</p><p>The hours on this website are placeholders until the clinic confirms them. The emergency line is still the right first call when you are worried tonight.</p><ul><li>Call for true emergencies</li><li>Use the form or WhatsApp for routine requests</li><li>Have your location ready if we need to guide you in</li></ul>', '<p>إذا كان الحيوان ينزف أو يعسر تنفسه أو انهار أو تعرّض لسم أو لا يستطيع الوقوف، فاتّصل. واتساب ممتاز لصورة كتلة في الجلد أو لتغيير موعد. وهو الأداة الخطأ حين تحتاج صوتاً الآن.</p><p>الأوقات في هذا الموقع تجريبية حتى تؤكدها العيادة. ويبقى خط الطوارئ الاتصال الأول الصحيح إذا أقلقك الأمر الليلة.</p><ul><li>اتصل في الطوارئ الحقيقية</li><li>استخدم النموذج أو واتساب للطلبات العادية</li><li>جهّز موقعك إذا احتجنا إرشادك في الطريق</li></ul>', 'DQTEST Clinic', 1, '2026-09-01 09:00:00');

INSERT INTO settings (setting_key, value_en, value_ar) VALUES
('site_name', 'Veterinary Clinic – DQTEST', 'العيادة البيطرية – DQTEST'),
('legal_name', 'VETERINARY CLINIC– DQTEST LLC', 'عيادة بيطرية – DQTEST ذ.م.م'),
('slogan', 'Prevent • Protect • Heal', 'نقي • نحمي • نعالج'),
('tagline', 'For Every Animal', 'من أجل كل حيوان'),
('phone', '+968 0000 0000', '+968 0000 0000'),
('whatsapp', '+968 9000 0000', '+968 9000 0000'),
('email', 'info@dqtest-vet.example', 'info@dqtest-vet.example'),
('hours', 'Sunday–Thursday: 8:00–13:00 and 16:00–20:00. Friday and Saturday: emergency line only.', 'الأحد – الخميس: ٨:٠٠–١٣:٠٠ و٤:٠٠–٨:٠٠ مساءً. الجمعة والسبت: خط الطوارئ فقط.'),
('emergency', '+968 9000 0001', '+968 9000 0001'),
('address', 'P.O. Box 182, P.C. 512, Al Buraymi, Oman', 'ص.ب ١٨٢، الرمز البريدي ٥١٢، البريمي، سلطنة عُمان'),
('city', 'Al Buraymi', 'البريمي'),
('meta_description', 'Veterinary care in Al Buraymi for cats, dogs, birds, camels, goats, sheep, and horses.', 'رعاية بيطرية في البريمي للقطط والكلاب والطيور والإبل والماعز والضأن والخيل.'),
('facebook', '', ''),
('instagram', '', ''),
('map_query', 'Al Buraymi, Oman', 'Al Buraymi, Oman'),
('schema_hours', 'Su-Th 08:00-13:00, Su-Th 16:00-20:00', 'Su-Th 08:00-13:00, Su-Th 16:00-20:00');

INSERT INTO contact_messages (name, phone, email, animal_type, message, status, lang) VALUES
('Sample visitor', '+968 9000 0000', 'visitor@example.com', 'cat',
 'Sample message imported with the database so the inbox is not empty. You can delete it.', 'new', 'en');

INSERT INTO appointments (owner_name, phone, animal_type, service_id, service_label, preferred_date, notes, status, lang) VALUES
('Sample owner', '+968 9000 0002', 'goat', 10, 'Parasite control / مكافحة الطفيليات', '2026-10-15',
 'Sample request imported with the database. Delete it when you start taking real bookings.', 'new', 'en');

SET FOREIGN_KEY_CHECKS = 1;
