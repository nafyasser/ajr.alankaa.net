-- ============================================================================
-- Al-Anqa Foundation for Education & Development
-- Full database schema + seed data
-- ----------------------------------------------------------------------------
-- Import this file via phpMyAdmin (Import tab) into a fresh database, OR run:
--   mysql -u USER -p DATABASE < schema.sql
--
-- Charset utf8mb4 throughout for full Arabic support.
-- Default admin login after import:  username "admin"  /  password "admin123"
--   (CHANGE THIS IMMEDIATELY after first login.)
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

-- ----------------------------------------------------------------------------
-- Table: stories
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `stories`;
CREATE TABLE `stories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_ar` VARCHAR(255) NOT NULL,
  `excerpt_en` TEXT,
  `excerpt_ar` TEXT,
  `body_en` LONGTEXT,
  `body_ar` LONGTEXT,
  `category` ENUM('family','education','therapy','rights','vocation','community','event') NOT NULL DEFAULT 'community',
  `image` VARCHAR(255) DEFAULT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `published` TINYINT(1) NOT NULL DEFAULT 1,
  `read_minutes` INT NOT NULL DEFAULT 4,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category` (`category`),
  KEY `published` (`published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: programs
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `programs`;
CREATE TABLE `programs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_ar` VARCHAR(255) NOT NULL,
  `short_en` TEXT,
  `short_ar` TEXT,
  `body_en` LONGTEXT,
  `body_ar` LONGTEXT,
  `order_num` INT NOT NULL DEFAULT 0,
  `published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `order_num` (`order_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: projects
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_ar` VARCHAR(255) NOT NULL,
  `short_en` TEXT,
  `short_ar` TEXT,
  `body_en` LONGTEXT,
  `body_ar` LONGTEXT,
  `status` ENUM('ongoing','annual','seasonal','completed','flagship') NOT NULL DEFAULT 'ongoing',
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: donations
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `donations`;
CREATE TABLE `donations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `donor_name` VARCHAR(255) NOT NULL,
  `donor_email` VARCHAR(255) NOT NULL,
  `donor_phone` VARCHAR(60),
  `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `currency` VARCHAR(8) NOT NULL DEFAULT 'USD',
  `donation_type` ENUM('onetime','monthly','annual','sponsorship') NOT NULL DEFAULT 'onetime',
  `directed_to` VARCHAR(120) DEFAULT NULL,
  `donor_type` ENUM('individual','corporate','nonprofit') NOT NULL DEFAULT 'individual',
  `message` TEXT,
  `anonymous` TINYINT(1) NOT NULL DEFAULT 0,
  `newsletter` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('pending','contacted','confirmed','received','cancelled') NOT NULL DEFAULT 'pending',
  `notes` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: bookings
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service` VARCHAR(160) DEFAULT NULL,
  `preferred_date` DATE DEFAULT NULL,
  `preferred_time` VARCHAR(40) DEFAULT NULL,
  `specialist_pref` VARCHAR(160) DEFAULT NULL,
  `child_name` VARCHAR(160) DEFAULT NULL,
  `child_age` VARCHAR(40) DEFAULT NULL,
  `relationship` VARCHAR(80) DEFAULT NULL,
  `parent_name` VARCHAR(160) NOT NULL,
  `parent_phone` VARCHAR(60) NOT NULL,
  `parent_email` VARCHAR(255) DEFAULT NULL,
  `family_id` INT UNSIGNED DEFAULT NULL,
  `notes` TEXT,
  `status` ENUM('new','contacted','confirmed','completed','cancelled') NOT NULL DEFAULT 'new',
  `admin_notes` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `family_id` (`family_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: volunteers
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `volunteers`;
CREATE TABLE `volunteers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(120) NOT NULL,
  `last_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(60) NOT NULL,
  `area` VARCHAR(160) DEFAULT NULL,
  `hours_per_week` VARCHAR(60) DEFAULT NULL,
  `motivation` TEXT,
  `status` ENUM('new','interviewing','accepted','onboarding','active','inactive','rejected') NOT NULL DEFAULT 'new',
  `admin_notes` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: messages (contact form)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(160) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(60) DEFAULT NULL,
  `subject` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(80) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: newsletter
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `newsletter`;
CREATE TABLE `newsletter` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `name` VARCHAR(160) DEFAULT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: admins
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(160) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('superadmin','admin','editor') NOT NULL DEFAULT 'admin',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: families (beneficiary portal accounts)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `families`;
CREATE TABLE `families` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `parent_name` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(60) DEFAULT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `verified` TINYINT(1) NOT NULL DEFAULT 0,
  `active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: children
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `children`;
CREATE TABLE `children` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `family_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `birthdate` DATE DEFAULT NULL,
  `gender` ENUM('male','female','other') DEFAULT NULL,
  `diagnosis` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `family_id` (`family_id`),
  CONSTRAINT `fk_children_family` FOREIGN KEY (`family_id`) REFERENCES `families` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: reports (session reports for families)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `child_id` INT UNSIGNED NOT NULL,
  `session_date` DATE DEFAULT NULL,
  `service_type` VARCHAR(160) DEFAULT NULL,
  `specialist` VARCHAR(160) DEFAULT NULL,
  `summary` TEXT,
  `next_steps` TEXT,
  `private_notes` TEXT,
  `visible_to_family` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `child_id` (`child_id`),
  CONSTRAINT `fk_reports_child` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: settings (key/value)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `key_name` VARCHAR(80) NOT NULL,
  `value` TEXT,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET foreign_key_checks = 1;

-- ============================================================================
-- SEED DATA
-- ============================================================================

-- ---- Admin user (admin / admin123) ----
-- The hash below is password_hash('admin123', PASSWORD_DEFAULT).
INSERT INTO `admins` (`username`, `password`, `name`, `email`, `role`) VALUES
('admin', '$2y$12$eSQMCgIiyfn.dHrc4f5P1ebIup6/xkuIp7tv7OXdbLXoZAiAEuDQy', 'Site Administrator', 'info@alankaa.net', 'superadmin');

-- ---- Settings ----
INSERT INTO `settings` (`key_name`, `value`) VALUES
('site_name_en', 'Al-Anqa Foundation for Education & Development'),
('site_name_ar', 'مؤسسة العنقاء للتعليم والتنمية'),
('tagline_en', 'Every child deserves to soar.'),
('tagline_ar', 'كلّ طفل يستحقّ التحليق.'),
('phone', '0981024107'),
('email', 'info@alankaa.net'),
('address_en', 'Al-Mohajeren, next to Al-Afif Park, Damascus, Syria'),
('address_ar', 'المهاجرين، جانب حديقة العفيف، دمشق، سوريا'),
('hours_en', 'Sunday–Thursday, 9:00 AM – 4:00 PM'),
('hours_ar', 'الأحد–الخميس، 9:00 صباحًا – 4:00 مساءً'),
('facebook', 'https://www.facebook.com/p/%D9%85%D8%A4%D8%B3%D8%B3%D8%A9-%D8%A7%D9%84%D8%B9%D9%86%D9%82%D8%A7%D8%A1-%D9%84%D9%84%D8%AA%D8%B9%D9%84%D9%8A%D9%85-%D9%88%D8%A7%D9%84%D8%AA%D9%86%D9%85%D9%8A%D8%A9-100092361827157/'),
('established', '2024');

-- ---- Programs (6) ----
INSERT INTO `programs` (`slug`, `title_en`, `title_ar`, `short_en`, `short_ar`, `body_en`, `body_ar`, `order_num`, `published`) VALUES
('diagnosis-assessment', 'Diagnosis & Assessment', 'التشخيص والتقييم',
 'A careful, child-friendly evaluation that turns worry into a clear, shared understanding of how your child learns and grows.',
 'تقييم دقيق وودود يحوّل القلق إلى فهمٍ واضحٍ ومشترَك لكيفية تعلّم طفلك ونموّه.',
 '<p>Every journey with us begins by understanding the whole child. Our assessment program brings together developmental, speech, motor and learning evaluations in one calm, welcoming process. Rather than reducing a child to a label, we build a detailed picture of strengths, challenges and the supports that will help most.</p><p>Families sit with our specialists, share their observations, and leave with a plain-language report and a practical plan. Early, accurate assessment is the foundation of everything that follows — it is how good intervention begins.</p>',
 '<p>تبدأ كل رحلة معنا بفهم الطفل كاملًا. يجمع برنامج التقييم لدينا بين التقييمات التطورية واللغوية والحركية والتعليمية في عمليةٍ واحدةٍ هادئةٍ ومرحِّبة. وبدلًا من اختزال الطفل في تصنيف، نبني صورةً مفصّلة عن نقاط القوة والتحديات والدعم الأكثر فائدة.</p><p>تجلس الأسر مع أخصائيينا، وتشارك ملاحظاتها، وتغادر بتقريرٍ بلغةٍ واضحة وخطةٍ عملية. التقييم المبكر والدقيق هو أساس كل ما يأتي بعده — وبه يبدأ التدخّل الجيّد.</p>',
 1, 1),
('speech-language-therapy', 'Speech & Language Therapy', 'علاج النطق واللغة',
 'Helping children find their voice — through words, signs, pictures or devices — so they can connect, ask and belong.',
 'نساعد الأطفال على إيجاد صوتهم — بالكلمات أو الإشارة أو الصور أو الأجهزة — ليتواصلوا ويسألوا وينتموا.',
 '<p>Communication is a right, not a reward for those who speak easily. Our speech and language therapists work on understanding, expression, social communication and feeding, always meeting the child where they are.</p><p>For some children that means clearer speech; for others it means signs, picture systems or communication devices. Every method is welcome if it helps a child be understood. We coach families too, because the most powerful therapy happens in everyday conversation at home.</p>',
 '<p>التواصل حقٌّ، وليس مكافأةً لمن ينطق بسهولة. يعمل أخصائيو النطق واللغة لدينا على الفهم والتعبير والتواصل الاجتماعي والتغذية، ونلتقي دائمًا بالطفل عند النقطة التي هو فيها.</p><p>فلبعض الأطفال يعني ذلك نطقًا أوضح؛ ولآخرين يعني الإشارة أو أنظمة الصور أو أجهزة التواصل. كل وسيلة مُرحَّب بها إن ساعدت الطفل على أن يُفهَم. وندرّب الأسر أيضًا، لأن أقوى علاجٍ يحدث في المحادثات اليومية في البيت.</p>',
 2, 1),
('occupational-therapy', 'Occupational Therapy', 'العلاج الوظيفي',
 'Building the everyday skills of childhood — dressing, playing, writing, focusing — one confident step at a time.',
 'نبني مهارات الطفولة اليومية — اللبس واللعب والكتابة والتركيز — خطوةً واثقةً تلو الأخرى.',
 '<p>Occupational therapy is about the real work of being a child: getting dressed, holding a pencil, joining a game, managing a busy classroom. Our occupational therapists help children develop fine-motor control, coordination, sensory processing and independence.</p><p>Sessions look like play, but every activity is chosen with purpose. We work closely with families and teachers so new skills carry over into home and school, where they matter most.</p>',
 '<p>يهتمّ العلاج الوظيفي بالعمل الحقيقي للطفولة: ارتداء الملابس، والإمساك بالقلم، والمشاركة في اللعب، والتأقلم مع صفٍّ مزدحم. يساعد أخصائيونا الأطفال على تطوير التحكّم الحركي الدقيق والتناسق والمعالجة الحسّية والاستقلالية.</p><p>تبدو الجلسات كاللعب، لكن كل نشاطٍ مُختارٌ بهدف. ونعمل عن قربٍ مع الأسر والمعلمين كي تنتقل المهارات الجديدة إلى البيت والمدرسة، حيث تكون أهمّ ما تكون.</p>',
 3, 1),
('physical-therapy', 'Physical Therapy', 'العلاج الفيزيائي',
 'Strength, balance and movement — supporting children to sit, stand, walk and explore the world on their own terms.',
 'القوة والتوازن والحركة — ندعم الأطفال على الجلوس والوقوف والمشي واستكشاف العالم بطريقتهم.',
 '<p>Movement opens the world. Our physical therapists support children with motor delays, neurological conditions and physical disabilities to build strength, balance, posture and mobility.</p><p>We set goals that matter to the family — sitting to share a meal, walking into a classroom, playing in the park — and work toward them patiently. Where helpful, we advise on positioning, equipment and exercises families can continue at home.</p>',
 '<p>الحركة تفتح العالم. يدعم أخصائيو العلاج الفيزيائي لدينا الأطفال ذوي التأخّر الحركي والحالات العصبية والإعاقات الجسدية لبناء القوة والتوازن والوضعية والقدرة على الحركة.</p><p>نضع أهدافًا تهمّ الأسرة — الجلوس لمشاركة وجبة، أو المشي إلى الصف، أو اللعب في الحديقة — ونعمل نحوها بصبر. وعند الحاجة نقدّم المشورة حول الوضعيات والأدوات والتمارين التي يمكن للأسر متابعتها في البيت.</p>',
 4, 1),
('inclusive-education', 'Inclusive Education', 'التعليم الدامج',
 'Classrooms where children with and without disabilities learn side by side — and every learner is expected to belong.',
 'صفوفٌ يتعلّم فيها الأطفال ذوو الإعاقة وغيرهم جنبًا إلى جنب — حيث يُنتظَر من كل متعلّمٍ أن ينتمي.',
 '<p>Inclusive education is not a special room at the end of a corridor; it is an everyday classroom designed so every child can take part. We support children with individualised learning plans, adapted materials and classroom strategies, and we equip teachers to lead inclusive lessons with confidence.</p><p>The goal is simple and ambitious: children with disabilities learning alongside their peers, contributing, and being expected to succeed.</p>',
 '<p>التعليم الدامج ليس غرفةً خاصةً في آخر الممرّ؛ بل صفٌّ يوميٌّ مُصمَّمٌ ليتمكّن كل طفلٍ من المشاركة. ندعم الأطفال بخطط تعلّمٍ فردية وموادّ مُكيَّفة واستراتيجيات صفّية، ونُمكّن المعلمين من قيادة دروسٍ دامجة بثقة.</p><p>الهدف بسيطٌ وطموح: أن يتعلّم الأطفال ذوو الإعاقة إلى جانب أقرانهم، وأن يسهموا، وأن يُنتظَر منهم النجاح.</p>',
 5, 1),
('family-support', 'Family Support', 'دعم الأسرة',
 'Counselling, guidance and community for parents — because a supported family is a child''s strongest advocate.',
 'إرشادٌ ومشورةٌ ومجتمعٌ للأهل — فالأسرة المدعومة هي أقوى نصيرٍ للطفل.',
 '<p>Families are not visitors to our work; they are at the centre of it. Our family support program offers counselling, parent guidance, peer groups and practical help navigating school, health and daily life.</p><p>We listen to worries, celebrate progress, and make sure no parent feels alone with a diagnosis. When families are informed, supported and confident, their children thrive.</p>',
 '<p>الأسر ليست زائرةً لعملنا؛ بل في قلبه. يقدّم برنامج دعم الأسرة الإرشاد والمشورة للأهل ومجموعات الدعم والمساعدة العملية في التعامل مع المدرسة والصحة والحياة اليومية.</p><p>نُصغي للهموم، ونحتفي بالتقدّم، ونحرص ألّا يشعر أيّ والدٍ بالوحدة أمام التشخيص. وحين تكون الأسر مطّلعةً ومدعومةً وواثقة، يزدهر أطفالها.</p>',
 6, 1);

-- ---- Projects (7) ----
INSERT INTO `projects` (`slug`, `title_en`, `title_ar`, `short_en`, `short_ar`, `body_en`, `body_ar`, `status`, `featured`, `published`) VALUES
('early-detection', 'Early Detection', 'الكشف المبكر',
 'Reaching children in the earliest years, when support changes the trajectory of a whole life.',
 'نصل إلى الأطفال في سنواتهم الأولى، حين يغيّر الدعم مسار حياةٍ كاملة.',
 '<p>Early Detection is our flagship initiative. The science is unambiguous: the earlier a developmental difference is identified and supported, the greater the lifelong impact. Yet too many children are noticed late, after critical windows have narrowed.</p><p>This project brings developmental screening closer to families — through awareness, accessible assessment and rapid pathways into therapy. We work with parents, nurseries and health workers so that a concern becomes a plan in weeks, not years.</p><p>Early Detection rests on three pillars: raising awareness so families know what to look for; making screening and assessment easy to reach; and connecting every identified child quickly to the right support.</p>',
 '<p>«الكشف المبكر» هو مشروعنا الرئيسي. والعلم واضح: كلّما اكتُشِف الفارق التطوري ودُعِم مبكرًا، كان أثره على الحياة أكبر. ومع ذلك يُلاحَظ كثيرٌ من الأطفال متأخّرًا، بعد أن تضيق النوافذ الحرجة.</p><p>يقرّب هذا المشروع الفحص التطوري من الأسر — عبر التوعية والتقييم الميسَّر والمسارات السريعة نحو العلاج. نعمل مع الأهل ودور الحضانة والعاملين الصحّيين كي يتحوّل القلق إلى خطةٍ خلال أسابيع، لا سنوات.</p><p>يقوم «الكشف المبكر» على ثلاث ركائز: رفع الوعي ليعرف الأهل ما ينبغي ملاحظته؛ وتيسير الفحص والتقييم؛ وربط كل طفلٍ مُكتشَف سريعًا بالدعم المناسب.</p>',
 'flagship', 1, 1),
('inclusive-education-pathway', 'Inclusive Education Pathway', 'مسار التعليم الدامج',
 'Walking children and schools, step by step, from segregated provision toward genuine classroom inclusion.',
 'نرافق الأطفال والمدارس، خطوةً بخطوة، من التعليم المنفصل نحو دمجٍ صفّيٍّ حقيقي.',
 '<p>The Inclusive Education Pathway supports children to enter, stay and succeed in mainstream classrooms. We prepare individualised plans, adapt materials, and train teachers in the practical craft of inclusion.</p><p>Just as importantly, we work with whole schools — leadership, peers and parents — so that inclusion is owned by the community and not carried by one tired teacher alone.</p>',
 '<p>يدعم «مسار التعليم الدامج» الأطفال على الالتحاق بالصفوف العادية والبقاء فيها والنجاح. نُعدّ خططًا فردية، ونُكيّف المواد، وندرّب المعلمين على حِرفة الدمج العملية.</p><p>والأهمّ أننا نعمل مع المدارس بأكملها — الإدارة والأقران والأهل — كي يصبح الدمج ملكًا للمجتمع لا عبئًا على معلّمٍ واحدٍ منهك.</p>',
 'ongoing', 0, 1),
('vocational-training', 'Vocational Training', 'التدريب المهني',
 'Building real skills and pathways to work for older youth, so disability never means a closed door to a livelihood.',
 'نبني مهاراتٍ ومساراتٍ حقيقيةً نحو العمل لليافعين، كي لا تعني الإعاقة يومًا بابًا مغلقًا أمام الرزق.',
 '<p>Independence in adulthood begins long before adulthood. Our Vocational Training project helps older children and young adults build practical skills, work habits and confidence, with pathways toward training, apprenticeship and employment.</p><p>We focus on real abilities and real opportunities, partnering with workshops and employers who understand that an inclusive workforce is a stronger one.</p>',
 '<p>تبدأ استقلالية الكبار قبل سنّ الكبار بكثير. يساعد مشروع «التدريب المهني» الأطفال الأكبر واليافعين على بناء مهاراتٍ عملية وعادات عملٍ وثقة، مع مساراتٍ نحو التدريب والتلمذة والتوظيف.</p><p>نركّز على القدرات الحقيقية والفرص الحقيقية، بالشراكة مع ورشٍ وأرباب عملٍ يدركون أن قوة عملٍ دامجة هي قوةٌ أمتن.</p>',
 'ongoing', 0, 1),
('family-counseling', 'Family Counseling', 'الإرشاد الأسري',
 'A steady source of guidance and emotional support for parents walking an unfamiliar road.',
 'مصدرٌ ثابتٌ للإرشاد والدعم العاطفي للأهل في طريقٍ غير مألوف.',
 '<p>Family Counseling gives parents a confidential, compassionate space to process, plan and grow. We help families understand a diagnosis, navigate systems, and care for their own wellbeing alongside their child''s.</p><p>Through one-to-one counselling and parent groups, families build knowledge, resilience and a network that lasts well beyond any single session.</p>',
 '<p>يمنح «الإرشاد الأسري» الأهل مساحةً سرّيةً ورحيمةً للاستيعاب والتخطيط والنموّ. نساعد الأسر على فهم التشخيص، والتعامل مع الأنظمة، والعناية برفاهها إلى جانب رفاه طفلها.</p><p>من خلال الجلسات الفردية ومجموعات الأهل، تبني الأسر المعرفة والصلابة وشبكةً تدوم إلى ما بعد أيّ جلسةٍ منفردة.</p>',
 'ongoing', 0, 1),
('community-inclusion-days', 'Community Inclusion Days', 'أيام الدمج المجتمعي',
 'Public celebrations that bring disabled and non-disabled children together — and shift how a whole community sees ability.',
 'احتفالاتٌ عامة تجمع الأطفال ذوي الإعاقة وغيرهم — وتغيّر نظرة مجتمعٍ بأكمله إلى القدرة.',
 '<p>Inclusion is built in public as well as in clinics. Our annual Community Inclusion Days bring children, families and neighbours together for play, art, sport and celebration — with disabled and non-disabled children side by side.</p><p>These days do quiet, lasting work: they normalise difference, build friendships, and let a community see children with disabilities as children first.</p>',
 '<p>يُبنى الدمج في الفضاء العام كما في العيادات. تجمع «أيام الدمج المجتمعي» السنوية الأطفالَ والأسرَ والجيرانَ في اللعب والفنّ والرياضة والاحتفال — مع وجود الأطفال ذوي الإعاقة وغيرهم جنبًا إلى جنب.</p><p>تؤدّي هذه الأيام عملًا هادئًا ودائمًا: تُطبِّع الاختلاف، وتبني الصداقات، وتجعل المجتمع يرى الأطفال ذوي الإعاقة أطفالًا أوّلًا.</p>',
 'annual', 0, 1),
('summer-discovery-club', 'Summer Discovery Club', 'نادي الاكتشاف الصيفي',
 'A joyful summer of learning, friendship and play — keeping skills alive when school is out.',
 'صيفٌ مليءٌ بالتعلّم والصداقة واللعب — يُبقي المهارات حيّةً حين تُغلَق المدارس.',
 '<p>When the school year ends, progress should not pause. The Summer Discovery Club offers a structured, playful program of learning, creativity, movement and friendship through the summer months.</p><p>Children keep practising skills, parents get support and respite, and the season becomes a time of growth rather than a long gap.</p>',
 '<p>حين تنتهي السنة الدراسية، ينبغي ألّا يتوقّف التقدّم. يقدّم «نادي الاكتشاف الصيفي» برنامجًا منظَّمًا ومرحًا من التعلّم والإبداع والحركة والصداقة طوال أشهر الصيف.</p><p>يواصل الأطفال ممارسة مهاراتهم، ويحصل الأهل على دعمٍ ومتنفّس، ويغدو الصيف زمنَ نموٍّ لا فجوةً طويلة.</p>',
 'seasonal', 0, 1),
('awareness-advocacy', 'Awareness & Advocacy', 'التوعية والمناصرة',
 'Changing minds and policies, so the rights of children with disabilities are understood, defended and upheld.',
 'نغيّر العقول والسياسات، لتُفهَم حقوق الأطفال ذوي الإعاقة وتُصان وتُحترَم.',
 '<p>Services help individual children; advocacy changes the conditions that shape all of their lives. Through awareness campaigns, community education and dialogue with institutions, we work to make disability rights visible and real.</p><p>We tell honest stories, challenge stigma, and push — patiently and persistently — for schools, services and public spaces that include every child.</p>',
 '<p>الخدمات تساعد الأطفال فُرادى؛ والمناصرة تغيّر الظروف التي تشكّل حياتهم جميعًا. عبر حملات التوعية والتثقيف المجتمعي والحوار مع المؤسسات، نعمل على جعل حقوق ذوي الإعاقة مرئيةً وواقعية.</p><p>نروي قصصًا صادقة، ونتصدّى للوصم، وندفع — بصبرٍ ومثابرة — نحو مدارس وخدماتٍ وفضاءاتٍ عامة تتّسع لكل طفل.</p>',
 'ongoing', 0, 1);

-- ---- Stories (10) are inserted from the block below ----
-- (see remainder of this file)

-- ---- Stories (10) ----

INSERT INTO `stories` (slug, title_en, title_ar, excerpt_en, excerpt_ar, body_en, body_ar, category, image, featured, published, read_minutes) VALUES
('why-early-intervention-is-the-most-important-investment',
'Why early intervention is the most important investment we can make',
'لماذا يُعد التدخل المبكر أهم استثمار يمكننا تقديمه',
'In a child''s earliest years, the brain builds connections faster than at any other time in life. Early support does not just help today; it shapes a lifetime.',
'في السنوات الأولى من حياة الطفل، يبني الدماغ روابطه بوتيرة لا تتكرر لاحقًا. الدعم المبكر لا يساعد اليوم فحسب، بل يرسم ملامح حياة بأكملها.',
'<p>When a child is born, the brain is not a finished structure. It is a work in progress, building roughly a million new neural connections every second in the first years of life. This is the science behind a simple truth that guides everything we do at Al-Anqa: the earlier we begin, the further a child can go.</p><h2>The window that never opens this wide again</h2><p>Developmental science calls these first years a period of remarkable plasticity. The brain is extraordinarily responsive to experience, which means that thoughtful, targeted support during this time can change a child''s trajectory in ways that become much harder to achieve later. For a child with a developmental delay or disability, early intervention is not an optional extra. It is the difference between a barrier becoming permanent and a barrier being gently dissolved.</p><p>In our therapy rooms in Damascus, we see this every week. A two-year-old who arrives unable to sit unsupported. A child of three who has never made eye contact. A toddler whose family was told, quietly and without hope, to simply wait and see. With consistent, loving, evidence-based work, we watch these children reach milestones that once seemed impossibly far away.</p><blockquote>Early intervention does not change who a child is. It removes the obstacles standing between that child and everything they are capable of becoming.</blockquote><h2>It is also the most economical path</h2><p>There is a powerful and often overlooked truth here: early support is not only the most humane choice, it is the most efficient one. Skills that take months to build at age two can take years at age seven, if they can be built at all. Families who receive guidance early are spared years of uncertainty, and communities gain citizens who can learn, work, and contribute.</p><p>But economics is never our first language. What moves us is the look on a mother''s face the first time her son responds to his name, or the quiet pride of a father whose daughter takes her first independent steps in our gym. These moments are not luxuries. They are rights, and they are made possible by acting early.</p><h2>What early intervention really looks like</h2><p>It is rarely dramatic. It is patient, repetitive, and deeply individualised. A speech therapist kneeling to a child''s eye level. A physiotherapist turning an exercise into a game. A family coach sitting at a kitchen table, showing a tired parent how an ordinary moment can become a moment of growth. The work is slow, and then suddenly it is not, and a child crosses a threshold that changes everything.</p><p>If you are a parent reading this and wondering whether it is too soon to ask for help, let us be clear: it is almost never too early. Reaching out is not an admission that something is wrong. It is the single most powerful investment you can make in your child''s future, and we are here to make that step with you.</p>',
'<p>حين يولد الطفل، لا يكون دماغه بنيةً مكتملة، بل ورشةً نابضة بالحياة تبني نحو مليون رابطة عصبية جديدة في كل ثانية خلال السنوات الأولى. هذا العلم هو ما يقف خلف حقيقة بسيطة توجّه كل ما نقوم به في العنقاء: كلما بدأنا مبكرًا، استطاع الطفل أن يبلغ مدى أبعد.</p><h2>النافذة التي لا تتسع هكذا مرة أخرى</h2><p>يصف علم النمو هذه السنوات الأولى بأنها مرحلة مرونة استثنائية، إذ يكون الدماغ شديد الاستجابة للخبرة. وهذا يعني أن الدعم المدروس والموجَّه في هذا الوقت قادر على تغيير مسار حياة الطفل بطرق يصعب تحقيقها لاحقًا. وبالنسبة لطفل لديه تأخر نمائي أو إعاقة، فإن التدخل المبكر ليس رفاهية إضافية، بل هو الفرق بين أن يتحول الحاجز إلى عائق دائم، وبين أن يُذوَّب بلطف وصبر.</p><p>في غرف العلاج لدينا في دمشق، نرى ذلك كل أسبوع. طفل في الثانية يصل إلينا عاجزًا عن الجلوس دون سند. وطفل في الثالثة لم يبادر يومًا بتواصل بصري. وصغير قيل لأهله بهدوء وبلا أمل أن ينتظروا فحسب. ومع عمل ثابت ومحب ومبني على الأدلة، نشهد هؤلاء الأطفال يبلغون محطات كانت تبدو بعيدة المنال.</p><blockquote>التدخل المبكر لا يغيّر هوية الطفل، بل يزيح العوائق التي تقف بينه وبين كل ما يستطيع أن يصير إليه.</blockquote><h2>وهو كذلك المسار الأكثر جدوى</h2><p>ثمة حقيقة قوية كثيرًا ما تُغفل: الدعم المبكر ليس الخيار الأكثر إنسانية فحسب، بل الأكثر كفاءة أيضًا. فالمهارات التي تُبنى في أشهر في سن الثانية قد تستغرق سنوات في سن السابعة، إن أمكن بناؤها أصلًا. والأسر التي تتلقى التوجيه مبكرًا تُجنَّب سنوات من الحيرة، ويكسب المجتمع أبناءً قادرين على التعلم والعمل والعطاء.</p><p>لكن لغة الأرقام ليست لغتنا الأولى. ما يحرّكنا حقًا هو ملامح أمٍّ حين يستجيب ابنها لاسمه للمرة الأولى، أو فخر أبٍ صامت ترى ابنته تخطو خطواتها المستقلة الأولى في صالتنا. هذه اللحظات ليست ترفًا، بل حقوق، يصنعها التدخل المبكر.</p><h2>كيف يبدو التدخل المبكر فعليًا</h2><p>نادرًا ما يكون مشهدًا دراميًا. إنه صبور ومتكرر وشديد الخصوصية لكل طفل. أخصائية نطق تنحني لمستوى عيني الطفل. ومعالج فيزيائي يحوّل التمرين إلى لعبة. ومرشدة أسرية تجلس إلى طاولة المطبخ لتُري أبًا منهكًا كيف تصبح لحظة عادية لحظة نمو. عمل بطيء، ثم فجأة لا يعود بطيئًا، فيعبر الطفل عتبةً تغيّر كل شيء.</p><p>وإن كنتَ والدًا تقرأ هذه السطور وتتساءل إن كان من المبكر طلب المساعدة، فلنكن واضحين: نادرًا ما يكون الوقت مبكرًا جدًا. إن مدّ يدك ليس اعترافًا بوجود خلل، بل هو أقوى استثمار يمكنك تقديمه لمستقبل طفلك، ونحن هنا لنخطو معك هذه الخطوة.</p>',
'therapy', NULL, 1, 1, 6),

('parents-as-partners-how-families-shape-therapy',
'Parents as partners: how families shape the work of therapy',
'الأهل شركاء: كيف تصوغ الأسرة عمل العلاج',
'A therapist sees a child for an hour a week. A parent lives every other hour. Real progress happens when families are not spectators, but partners.',
'يرى المعالج الطفل ساعةً في الأسبوع، بينما يعيش الأهل كل الساعات الأخرى. التقدم الحقيقي يحدث حين يكون الأهل شركاء لا متفرجين.',
'<p>There is a quiet myth in the world of therapy: that healing happens inside the clinic, behind a closed door, in the hands of an expert. At Al-Anqa, we have learned the opposite. The most important therapist in any child''s life is not on our staff. It is the parent who wakes with them, feeds them, comforts them, and dreams for them.</p><h2>The arithmetic of time</h2><p>Consider the numbers honestly. A child may attend an hour of speech therapy each week. That is one hour out of one hundred and sixty-eight. If the other one hundred and sixty-seven hours do not reinforce that work, even the finest therapy struggles to take root. But when a family understands the goals, practises gently at home, and weaves new skills into daily life, the impact multiplies far beyond anything a clinic alone could achieve.</p><blockquote>We do not treat children in isolation. We coach families, because the family is the environment in which a child grows every single day.</blockquote><p>This is why our therapists spend as much time teaching parents as they do working directly with children. We show a mother how to turn mealtime into communication practice. We help a father understand why his son seeks deep pressure and how to offer it. We sit with grandparents who are raising a grandchild and answer the questions they were too anxious to ask anyone else.</p><h2>From instruction to confidence</h2><p>Many parents arrive feeling powerless. They have been handed a diagnosis and a long list of things their child cannot yet do. Our first task is often not clinical at all. It is to restore a family''s sense that they are capable, that they already know their child better than anyone, and that their instincts matter.</p><p>When a parent succeeds at home, something shifts. The exhaustion does not vanish, but it gains direction. A mother who once felt she was failing begins to see herself as her child''s first teacher. A father who felt sidelined becomes an active partner in a plan he helped shape. This confidence is not a soft extra. It is one of the strongest predictors of how far a child will progress.</p><h2>A partnership, not a hierarchy</h2><p>True partnership means we listen as much as we advise. Parents tell us what works in their home, what their culture honours, what their child loves and fears. We bring clinical knowledge; they bring lived expertise. Neither is complete without the other.</p><p>We also know that families here carry burdens that have nothing to do with disability: economic pressure, displacement, the long weight of difficult years. We hold this in mind. We do not ask parents to be perfect. We ask only that they walk alongside us, at whatever pace their life allows, and we promise to walk alongside them in return. That is what partnership means, and it is the heart of everything we do.</p>',
'<p>ثمة أسطورة هادئة في عالم العلاج، مفادها أن الشفاء يحدث داخل العيادة، خلف باب مغلق، بين يدي خبير. في العنقاء تعلّمنا العكس تمامًا. فأهم معالج في حياة أي طفل ليس من بين فريقنا، بل هو الأب أو الأم الذي يستيقظ معه ويطعمه ويواسيه ويحلم له.</p><h2>حساب الوقت</h2><p>لنتأمل الأرقام بصدق. قد يحضر الطفل ساعةً من علاج النطق كل أسبوع، أي ساعة واحدة من أصل مئة وثمانٍ وستين ساعة. وإن لم تعزّز الساعات السبع والستون بعد المئة هذا العمل، فإن أرقى علاج يكافح ليترسّخ. أما حين تفهم الأسرة الأهداف، وتتدرّب بلطف في البيت، وتنسج المهارات الجديدة في تفاصيل اليوم، فإن الأثر يتضاعف بما يتجاوز كل ما تستطيع العيادة وحدها تحقيقه.</p><blockquote>نحن لا نعالج الأطفال بمعزل عن محيطهم، بل نرافق الأسر ونرشدها، لأن الأسرة هي البيئة التي ينمو فيها الطفل كل يوم.</blockquote><p>لذلك يقضي معالجونا في تدريب الأهل وقتًا لا يقل عن وقت عملهم المباشر مع الأطفال. نُري الأم كيف تحوّل وجبة الطعام إلى تدريب على التواصل. ونساعد الأب على فهم لماذا يبحث ابنه عن الضغط العميق وكيف يوفّره له. ونجلس مع جدّين يربّيان حفيدهما لنجيب عن أسئلة لم يجرؤا على طرحها على أحد سوانا.</p><h2>من التلقين إلى الثقة</h2><p>يصل كثير من الأهل وهم يشعرون بالعجز. فقد تلقّوا تشخيصًا وقائمة طويلة بما لا يستطيع طفلهم فعله بعد. ومهمتنا الأولى كثيرًا ما لا تكون علاجية على الإطلاق، بل أن نعيد للأسرة إحساسها بأنها قادرة، وأنها تعرف طفلها أكثر من أي أحد، وأن حدسها مهم.</p><p>وحين ينجح أحد الوالدين في البيت، يتبدّل شيء ما. لا يختفي الإرهاق، لكنه يكتسب اتجاهًا. فالأم التي شعرت يومًا أنها تفشل تبدأ برؤية نفسها معلّمة طفلها الأولى، والأب الذي شعر بأنه مُقصى يصير شريكًا فاعلًا في خطة شارك في رسمها. هذه الثقة ليست إضافة هامشية، بل من أقوى ما يتنبأ بمدى تقدم الطفل.</p><h2>شراكة لا تراتبية</h2><p>الشراكة الحقيقية تعني أن نُصغي بقدر ما ننصح. يخبرنا الأهل بما ينجح في بيوتهم، وبما تكرّمه ثقافتهم، وبما يحبه طفلهم ويخافه. نحن نقدّم المعرفة السريرية، وهم يقدّمون الخبرة المعيشة، ولا يكتمل أحدهما دون الآخر.</p><p>ونعلم أيضًا أن الأسر هنا تحمل أعباءً لا علاقة لها بالإعاقة: ضغط اقتصادي، ونزوح، وثقل سنوات صعبة طويلة. نضع ذلك في حسباننا. لا نطلب من الأهل أن يكونوا مثاليين، بل نطلب فقط أن يسيروا إلى جانبنا بالوتيرة التي تسمح بها حياتهم، ونعدهم بأن نسير إلى جانبهم بالمقابل. هذا هو معنى الشراكة، وهذا هو قلب كل ما نفعله.</p>',
'family', NULL, 0, 1, 5),

('inclusive-classrooms-from-idea-to-everyday-practice',
'Inclusive classrooms: from idea to everyday practice',
'الصفوف الدامجة: من الفكرة إلى الممارسة اليومية',
'Inclusion is easy to praise and hard to build. It is not a ramp or a slogan. It is a thousand daily decisions that say: every child belongs here.',
'الدمج سهل المديح وصعب البناء. فهو ليس منحدرًا ولا شعارًا، بل ألف قرار يومي يقول: كل طفل ينتمي إلى هنا.',
'<p>Almost everyone agrees that children with disabilities deserve to learn alongside their peers. Inclusion has become a word people are proud to say. But there is a wide and honest gap between believing in inclusion and knowing how to make it real on an ordinary Tuesday morning, in a crowded classroom, with twenty-eight children and one tired teacher.</p><h2>Inclusion is not a place; it is a practice</h2><p>It is tempting to think inclusion means simply enrolling a child with a disability in a mainstream school. But a child can sit in a classroom and still be profoundly excluded: unable to follow the lesson, unseen by peers, unsupported by a teacher who was never shown how. Physical presence is the beginning, not the achievement.</p><p>Real inclusion is built from small, deliberate practices. It is a teacher who learns to give instructions in more than one way. It is a lesson designed so that a child who cannot write can still show what they know. It is a seating arrangement that invites participation rather than isolation. None of this requires a miracle. It requires intention, training, and belief.</p><blockquote>A classroom does not become inclusive because a child with a disability walks in. It becomes inclusive when the room changes to make room for that child.</blockquote><h2>What we do with schools</h2><p>At Al-Anqa, we work directly with teachers in Damascus, because we believe inclusion succeeds or fails in their hands. We do not arrive with criticism. We arrive with practical tools: strategies for managing diverse needs, ways to adapt materials without doubling the workload, and simple techniques that help every child in the room, not only those with a diagnosis.</p><p>What surprises many teachers is that inclusive methods tend to lift the whole class. Clearer instructions, more visual support, more varied ways of showing learning, these benefit the quiet child, the restless child, the child learning in a second language. Inclusion, done well, is simply good teaching made visible.</p><h2>Changing hearts, not only methods</h2><p>The hardest barrier is rarely the curriculum. It is attitude. Some teachers, through no fault of their own, were taught that certain children belong elsewhere. Some parents of other children worry that inclusion will slow their own. Patiently, respectfully, we work to change this. We share stories of children who flourished. We invite teachers to witness what their students can do when given the chance.</p><p>Inclusion is not a favour we grant to children with disabilities. It is the recognition that a classroom which welcomes every kind of mind is a richer, kinder, and more honest reflection of the world these children will one day share. We are building that classroom, one practice and one teacher at a time.</p>',
'<p>يكاد الجميع يتفقون على أن للأطفال ذوي الإعاقة الحق في التعلم إلى جانب أقرانهم، حتى صار الدمج كلمة يفخر الناس بترديدها. لكن ثمة فجوة واسعة وصادقة بين الإيمان بالدمج ومعرفة كيف نجعله حقيقة في صباح ثلاثاء عادي، داخل صف مكتظ يضم ثمانية وعشرين طفلًا ومعلمة واحدة منهكة.</p><h2>الدمج ليس مكانًا، بل ممارسة</h2><p>من المغري أن نظن أن الدمج يعني مجرد تسجيل طفل ذي إعاقة في مدرسة عادية. لكن الطفل قد يجلس في الصف وهو مُقصى في العمق: عاجز عن متابعة الدرس، لا يراه أقرانه، ولا يدعمه معلم لم يُدرَّب يومًا على ذلك. فالحضور الجسدي بداية، لا إنجازًا.</p><p>الدمج الحقيقي يُبنى من ممارسات صغيرة مقصودة. هو معلم يتعلم أن يعطي التعليمات بأكثر من طريقة، ودرس مصمَّم بحيث يستطيع طفل لا يقدر على الكتابة أن يُظهر ما يعرفه، وترتيب للمقاعد يدعو إلى المشاركة بدل العزلة. لا يتطلب أيٌّ من هذا معجزة، بل يتطلب نيّة وتدريبًا وإيمانًا.</p><blockquote>لا يصبح الصف دامجًا لأن طفلًا ذا إعاقة دخله، بل يصبح دامجًا حين تتغير الغرفة لتتسع له.</blockquote><h2>ماذا نفعل مع المدارس</h2><p>في العنقاء نعمل مباشرةً مع المعلمين في دمشق، لأننا نؤمن أن الدمج ينجح أو يخفق بين أيديهم. ولا نأتي محمّلين بالنقد، بل بأدوات عملية: استراتيجيات لإدارة الاحتياجات المتنوعة، وطرائق لتكييف المواد دون مضاعفة العبء، وتقنيات بسيطة تفيد كل طفل في الغرفة، لا أصحاب التشخيص وحدهم.</p><p>وما يفاجئ كثيرًا من المعلمين أن الأساليب الدامجة تنهض بالصف كله. فالتعليمات الأوضح، والدعم البصري الأكبر، وتنويع طرق إظهار التعلم، كلها تفيد الطفل الخجول والطفل كثير الحركة والطفل الذي يتعلم بلغة ثانية. الدمج، حين يُحسَن، ليس سوى تعليم جيد صار مرئيًا.</p><h2>تغيير القلوب لا الأساليب وحدها</h2><p>أصعب الحواجز نادرًا ما يكون المنهاج، بل الموقف. فبعض المعلمين، دون ذنب منهم، نشؤوا على أن أطفالًا بعينهم مكانهم في مكان آخر. وبعض أهالي الأطفال الآخرين يخشون أن يبطئ الدمج تقدّم أبنائهم. وبصبر واحترام نعمل على تغيير ذلك. نروي قصص أطفال ازدهروا، وندعو المعلمين ليشهدوا ما يقدر عليه طلابهم حين تُتاح لهم الفرصة.</p><p>الدمج ليس منّةً نمنحها للأطفال ذوي الإعاقة، بل هو إقرار بأن الصف الذي يرحّب بكل أنماط العقول هو انعكاس أغنى وأرحم وأصدق للعالم الذي سيتقاسمونه يومًا. ونحن نبني ذلك الصف، ممارسةً ممارسة، ومعلمًا معلمًا.</p>',
'education', NULL, 0, 1, 6),

('occupational-therapy-is-not-just-exercises',
'Occupational therapy is not just exercises',
'العلاج الوظيفي ليس مجرد تمارين',
'When people picture occupational therapy, they imagine stretches and equipment. The truth is more beautiful: it is the work of helping a child live their own life.',
'حين يتخيّل الناس العلاج الوظيفي، يتصورون تمارين وأجهزة. الحقيقة أجمل من ذلك: إنه فنّ مساعدة الطفل على أن يعيش حياته بنفسه.',
'<p>The phrase occupational therapy confuses many families when they first hear it. They wonder what occupation a small child could possibly have. The answer is the most important one imaginable: a child''s occupation is to play, to learn, to dress, to eat, to belong. Occupational therapy is the work of helping a child do the everyday things that make a life their own.</p><h2>The meaning hidden in a word</h2><p>An occupational therapist does not simply prescribe exercises. They look at the whole of a child''s daily life and ask a deceptively simple question: what is getting in the way, and how can we remove it? Sometimes the barrier is in the body, a hand that cannot yet grip a spoon. Sometimes it is in the senses, a world that feels too loud, too bright, too overwhelming to navigate. Sometimes it is in the environment, a space designed without thought for how this particular child moves through it.</p><blockquote>We do not ask a child to fit into the world as it is. We ask how the world, and the child, can meet halfway.</blockquote><p>This is why our occupational therapists in Damascus spend so much time observing. Before they intervene, they watch a child eat, play, react, and rest. They notice what most people miss: the child who covers their ears not from defiance but from genuine pain, the child whose handwriting struggles trace back to how they sit, the child whose meltdowns are a body asking for help it cannot name.</p><h2>The art of the ordinary</h2><p>Much of our work looks, to an outsider, like play. A therapist and a child building a tower, swinging, pouring water, threading beads. But each activity is chosen with intention, targeting balance, coordination, attention, or the ability to tolerate sensation. We hide the therapy inside the joy, because a child who is enjoying themselves learns far more than a child who is enduring a drill.</p><p>And the goals are never abstract. We are not chasing exercises for their own sake. We are working toward a boy holding his own spoon at the family table. A girl fastening her own buttons before school. A child sitting calmly enough to share a story with their mother at the end of the day. These are the true milestones, and they are profound.</p><h2>Independence as dignity</h2><p>At its heart, occupational therapy is about dignity. Every task a child masters on their own is a small reclaiming of independence, a quiet declaration that they can act upon their world rather than only be acted upon. When a child does something for the first time without help, the pride on their face needs no translation.</p><p>So when a parent asks what occupational therapy really is, we answer honestly: it is the patient, creative, deeply respectful work of helping your child live their life as fully and as independently as they possibly can. That is not just exercises. That is everything.</p>',
'<p>تربك عبارة "العلاج الوظيفي" كثيرًا من الأسر حين تسمعها أول مرة، فيتساءلون: أيّ وظيفة قد تكون لطفل صغير؟ والجواب من أهم ما يمكن تخيّله: وظيفة الطفل أن يلعب ويتعلم ويلبس ويأكل وينتمي. والعلاج الوظيفي هو فنّ مساعدة الطفل على القيام بأمور الحياة اليومية التي تجعل حياته حياته هو.</p><h2>المعنى المختبئ في كلمة</h2><p>لا يكتفي أخصائي العلاج الوظيفي بوصف تمارين، بل ينظر إلى حياة الطفل اليومية كاملة ويطرح سؤالًا يبدو بسيطًا: ما الذي يقف عائقًا، وكيف نزيله؟ فأحيانًا يكون الحاجز في الجسد، كيدٍ لا تستطيع بعد أن تمسك ملعقة. وأحيانًا في الحواس، كعالم يبدو شديد الصخب والإبهار والإرهاق. وأحيانًا في البيئة، كفضاء صُمِّم دون مراعاة لكيفية حركة هذا الطفل بالذات.</p><blockquote>نحن لا نطلب من الطفل أن يتكيّف مع العالم كما هو، بل نسأل كيف يلتقي العالم والطفل في منتصف الطريق.</blockquote><p>لذلك يقضي أخصائيونا في دمشق وقتًا طويلًا في الملاحظة. فقبل أن يتدخّلوا، يراقبون الطفل وهو يأكل ويلعب ويتفاعل ويستريح، وينتبهون إلى ما يفوت أكثر الناس: الطفل الذي يسدّ أذنيه لا تمرّدًا بل من ألم حقيقي، والطفل الذي تعود صعوبات كتابته إلى طريقة جلوسه، والطفل الذي تكون نوبات انفعاله جسدًا يطلب عونًا لا يقدر على تسميته.</p><h2>فنّ العادي</h2><p>كثير من عملنا يبدو لغير المختص لعبًا. معالج وطفل يبنيان برجًا، أو يتأرجحان، أو يسكبان الماء، أو ينظمان الخرز. لكن كل نشاط مُختار بنيّة، يستهدف التوازن أو التناسق أو الانتباه أو القدرة على احتمال الإحساس. نخبّئ العلاج داخل الفرح، لأن الطفل المستمتع يتعلم أضعاف ما يتعلمه الطفل الذي يكابد تمرينًا.</p><p>والأهداف ليست مجرّدة قط. فنحن لا نلاحق التمارين لذاتها، بل نعمل من أجل صبيّ يمسك ملعقته على مائدة العائلة، وفتاة تزرّر أزرارها بنفسها قبل المدرسة، وطفل يجلس هادئًا بما يكفي ليتشارك حكاية مع أمه في آخر اليوم. هذه هي المحطات الحقيقية، وهي عظيمة في أثرها.</p><h2>الاستقلال كرامة</h2><p>في جوهره، العلاج الوظيفي يدور حول الكرامة. فكل مهمة يتقنها الطفل بمفرده استعادةٌ صغيرة للاستقلال، وإعلانٌ هادئ بأنه قادر على أن يفعل في عالمه لا أن يُفعَل به فحسب. وحين ينجز الطفل شيئًا للمرة الأولى دون مساعدة، لا يحتاج الفخر على وجهه إلى ترجمة.</p><p>فحين يسأل أحد الأهل عن حقيقة العلاج الوظيفي، نجيب بصدق: إنه العمل الصبور المبدع العميق الاحترام لمساعدة طفلك على أن يعيش حياته بأكمل وأكثر استقلال ممكن. وهذا ليس مجرد تمارين، بل هو كل شيء.</p>',
'therapy', NULL, 0, 1, 6),

('a-childs-right-to-be-included-is-not-optional',
'A child''s right to be included is not optional',
'حقّ الطفل في الدمج ليس خيارًا',
'Inclusion is sometimes treated as a kindness we may choose to offer. It is not. It is a right every child holds, and rights are not granted at our convenience.',
'يُعامَل الدمج أحيانًا كلطفٍ نختار أن نمنحه، وليس كذلك. إنه حقٌّ يملكه كل طفل، والحقوق لا تُمنَح وفق ما يناسبنا.',
'<p>There is a gentle but dangerous habit in how societies talk about children with disabilities. We speak of helping them, including them, accommodating them, as though these were generous gifts we may offer when resources and patience allow. But inclusion is not charity. It is not a favour. It is a right, and the distinction changes everything.</p><h2>The difference between kindness and justice</h2><p>When we treat inclusion as kindness, it becomes optional. It can be withdrawn when budgets tighten or attitudes harden. A child''s place in school, in play, in community life becomes contingent on the goodwill of others. But a right does not depend on goodwill. A right belongs to the child whether or not anyone feels generous that day.</p><p>The world has agreed on this. The Convention on the Rights of Persons with Disabilities, which the global community has overwhelmingly endorsed, is clear: children with disabilities have the same right to education, to participation, to dignity as every other child. This is not aspiration. It is a commitment that nations and communities have made.</p><blockquote>A right that can be revoked the moment it becomes inconvenient was never truly a right. It was only a kindness wearing a borrowed name.</blockquote><h2>What this means in practice</h2><p>Reframing inclusion as a right reshapes the questions we ask. We no longer ask whether a child with a disability deserves to be in the classroom. We ask what the classroom must do to honour that child''s rightful place. The burden shifts. It is no longer the child who must earn entry by proving they can cope. It is the community that must remove the barriers it built.</p><p>This matters deeply for families. When a parent understands that inclusion is their child''s right, they advocate differently. They are not asking for a favour they might be refused. They are claiming something that already belongs to their child. That posture carries a quiet, unshakeable strength.</p><h2>Living the principle</h2><p>At Al-Anqa, we hold this principle at the centre of everything. When we sit with a school, we do not plead for a child to be tolerated. We speak of obligations and of rights. When we work with a family, we help them see their child not as a problem requiring permission, but as a person holding entitlements that the rest of us are bound to respect.</p><p>None of this denies the real difficulty of building inclusive systems. Resources are limited, attitudes are slow to change, and we must be patient and practical. But patience about how we achieve inclusion must never become doubt about whether we should. The child''s right is settled. Our only task is to make the world live up to it, and we will not stop until it does.</p>',
'<p>ثمة عادة لطيفة لكنها خطيرة في طريقة حديث المجتمعات عن الأطفال ذوي الإعاقة. نتحدث عن مساعدتهم ودمجهم ومراعاتهم، كأن هذه عطايا كريمة نمنحها حين تسمح الموارد ويتّسع الصبر. لكن الدمج ليس إحسانًا، وليس منّة، بل حقّ، وهذا التمييز يغيّر كل شيء.</p><h2>الفرق بين اللطف والعدل</h2><p>حين نعامل الدمج بوصفه لطفًا، يصير اختياريًا، يمكن سحبه حين تضيق الميزانيات أو تقسو المواقف، فيغدو مكان الطفل في المدرسة واللعب والحياة المجتمعية رهينًا بحسن نوايا الآخرين. أما الحقّ فلا يتوقف على حسن النية، بل يخصّ الطفل سواء شعر أحد بالكرم ذلك اليوم أم لم يشعر.</p><p>وقد اتفق العالم على ذلك. فاتفاقية حقوق الأشخاص ذوي الإعاقة، التي أقرّها المجتمع الدولي على نطاق واسع، واضحة: للأطفال ذوي الإعاقة الحق ذاته في التعليم والمشاركة والكرامة مثل سائر الأطفال. وهذا ليس طموحًا، بل التزام قطعته الأمم والمجتمعات.</p><blockquote>الحقّ الذي يُسلَب لحظة يصبح غير مريح لم يكن حقًّا حقيقيًا قط، بل كان لطفًا يرتدي اسمًا مستعارًا.</blockquote><h2>ماذا يعني ذلك عمليًا</h2><p>حين نعيد تأطير الدمج بوصفه حقًّا، تتبدّل أسئلتنا. لم نعد نسأل إن كان الطفل ذو الإعاقة يستحق أن يكون في الصف، بل نسأل ماذا يجب أن يفعل الصف ليكرّم مكانه المستحَق. ينتقل العبء عندئذ، فلم يعد الطفل هو من يجب أن يستحق الدخول بإثبات قدرته على التأقلم، بل صار المجتمع هو من يجب أن يزيل الحواجز التي بناها.</p><p>وهذا يهمّ الأسر في العمق. فحين يدرك الأهل أن الدمج حقّ لطفلهم، يدافعون عنه بطريقة مختلفة. إنهم لا يطلبون معروفًا قد يُرفض، بل يطالبون بشيء يملكه طفلهم أصلًا. وهذا الموقف يحمل قوة هادئة لا تتزعزع.</p><h2>أن نعيش المبدأ</h2><p>في العنقاء نضع هذا المبدأ في صميم كل ما نفعل. حين نجلس مع مدرسة، لا نتوسّل أن يُحتمَل وجود طفل، بل نتحدث عن واجبات وحقوق. وحين نعمل مع أسرة، نساعدها على أن ترى طفلها لا مشكلةً تحتاج إلى إذن، بل إنسانًا يملك استحقاقات نحن جميعًا ملزمون باحترامها.</p><p>ولا ينكر شيء من هذا الصعوبة الحقيقية في بناء أنظمة دامجة. فالموارد محدودة، والمواقف بطيئة التغيّر، وعلينا أن نكون صبورين وعمليين. لكن الصبر على كيفية تحقيق الدمج يجب ألّا يتحول أبدًا إلى شكٍّ في وجوب تحقيقه. حقّ الطفل محسوم، ومهمتنا الوحيدة أن نجعل العالم يرقى إليه، ولن نتوقف حتى يفعل.</p>',
'rights', NULL, 0, 1, 6),

('building-independence-vocational-pathways-for-young-adults',
'Building independence: vocational pathways for young adults',
'بناء الاستقلال: مسارات مهنية للشباب اليافعين',
'Childhood support is only the beginning. The real test is whether a young person with a disability can grow into a working, contributing, independent adult.',
'دعم الطفولة ليس سوى البداية. والاختبار الحقيقي هو ما إذا كان الشاب ذو الإعاقة قادرًا على أن يكبر ليصبح راشدًا عاملًا منتجًا مستقلًا.',
'<p>So much attention, rightly, goes to young children with disabilities. But children grow up. The toddler we supported through early intervention becomes a teenager, then a young adult, standing at the threshold of a question that quietly terrifies many families: what happens next? Vocational support is our answer, and it is one of the most important things we do.</p><h2>The cliff that families fear</h2><p>For many young people with disabilities, the end of childhood services can feel like the edge of a cliff. The therapies stop. The school structure disappears. And too often, society offers nothing in its place, no pathway to work, no expectation of contribution, no vision of a meaningful adult life. Parents who fought for years for their child''s development are left wondering whether all that progress will simply stall.</p><p>We refuse to accept that. A disability does not erase a person''s desire to be useful, to earn, to take pride in honest work. Our vocational programmes exist to turn that desire into reality.</p><blockquote>Every human being needs to feel that they contribute something the world values. This need does not disappear because a person has a disability.</blockquote><h2>From skills to livelihoods</h2><p>Our approach begins with the individual. We assess not only what a young person finds difficult, but what they are genuinely good at and what they love. One young man may have remarkable patience for detailed, repetitive craft. A young woman may have a warmth that makes her wonderful with customers. We build on strengths, not just compensate for limitations.</p><p>From there, we develop practical, marketable skills: handicrafts, food preparation, basic administrative tasks, trades suited to local demand in Damascus. Just as importantly, we teach the surrounding skills that determine whether someone keeps a job: punctuality, communication, problem-solving, the confidence to ask for help. And we work to connect graduates with real employers willing to look past assumptions and see ability.</p><h2>Changing what employers see</h2><p>One of our hardest and most rewarding tasks is shifting the perceptions of employers. Many have simply never considered hiring a person with a disability, and imagine difficulty where there is often loyalty, focus, and gratitude. When an employer takes the step and discovers a dependable, capable worker, something larger than one job is created. A door opens, and others walk through it.</p><p>The dignity of work runs deep. To earn one''s own income, to be relied upon, to have somewhere to be each morning, these are not small things. They are the foundation of an independent adult life. When we help a young person reach that, we are not just teaching a trade. We are honouring the full arc of a human life, and refusing to let it stop at the edge of childhood.</p>',
'<p>يتجه اهتمام كبير، عن حقّ، إلى الأطفال ذوي الإعاقة الصغار. لكن الأطفال يكبرون. فالصغير الذي رافقناه في التدخل المبكر يصير مراهقًا، ثم شابًا يافعًا يقف على عتبة سؤال يرعب كثيرًا من الأسر في صمت: وماذا بعد؟ الدعم المهني هو جوابنا، وهو من أهم ما نقوم به.</p><h2>الهاوية التي تخشاها الأسر</h2><p>بالنسبة لكثير من الشباب ذوي الإعاقة، قد تبدو نهاية خدمات الطفولة كحافة هاوية. تتوقف العلاجات، ويختفي نظام المدرسة، وكثيرًا ما لا يقدّم المجتمع شيئًا في المقابل: لا مسارًا إلى العمل، ولا توقّعًا بالإسهام، ولا رؤيةً لحياة راشدة ذات معنى. فيبقى الأهل الذين ناضلوا سنوات من أجل نمو أبنائهم يتساءلون إن كان كل ذلك التقدم سيتوقف.</p><p>ونحن نرفض قبول ذلك. فالإعاقة لا تمحو رغبة الإنسان في أن يكون نافعًا، وأن يكسب، وأن يفخر بعمل شريف. وبرامجنا المهنية موجودة لتحويل تلك الرغبة إلى واقع.</p><blockquote>يحتاج كل إنسان إلى أن يشعر بأنه يقدّم شيئًا يقدّره العالم، وهذه الحاجة لا تختفي لأن للمرء إعاقة.</blockquote><h2>من المهارات إلى موارد الرزق</h2><p>يبدأ نهجنا من الفرد. لا نقيّم ما يجده الشاب صعبًا فحسب، بل ما يبرع فيه حقًا وما يحبه. فقد يملك شاب صبرًا لافتًا على حِرَفٍ دقيقة متكررة، وقد تملك فتاة دفئًا يجعلها رائعة في التعامل مع الزبائن. نبني على نقاط القوة، لا أن نعوّض القصور فقط.</p><p>ومن هناك ننمّي مهارات عملية قابلة للتسويق: الحِرف اليدوية، وإعداد الطعام، والمهام الإدارية البسيطة، ومهنًا تناسب الطلب المحلي في دمشق. وبالقدر نفسه من الأهمية، نعلّم المهارات المحيطة التي تحدّد بقاء المرء في عمله: الالتزام بالمواعيد، والتواصل، وحلّ المشكلات، والثقة في طلب المساعدة. ونعمل على ربط الخريجين بأرباب عمل حقيقيين مستعدين لتجاوز الأحكام المسبقة ورؤية القدرة.</p><h2>تغيير ما يراه أرباب العمل</h2><p>من أصعب مهامنا وأكثرها مكافأةً تغيير تصورات أرباب العمل. فكثير منهم لم يفكّروا قط في توظيف شخص ذي إعاقة، ويتخيلون صعوبة حيث يوجد غالبًا الإخلاص والتركيز والامتنان. وحين يخطو ربّ عمل هذه الخطوة ويكتشف عاملًا قديرًا يُعتمد عليه، يُخلَق ما هو أكبر من وظيفة واحدة. ينفتح باب، ويعبر منه آخرون.</p><p>كرامة العمل عميقة الجذور. فأن يكسب المرء دخله، وأن يُعتمد عليه، وأن يكون له مكان يقصده كل صباح، ليست أمورًا صغيرة، بل هي أساس حياة راشدة مستقلة. وحين نساعد شابًا على بلوغ ذلك، فإننا لا نعلّمه حِرفة فحسب، بل نكرّم قوس حياة إنسان كامل، ونأبى أن يتوقف عند حافة الطفولة.</p>',
'vocation', NULL, 0, 1, 6),

('when-you-first-hear-the-diagnosis-a-guide-for-parents',
'When you first hear the diagnosis: a guide for parents',
'حين تسمع التشخيص للمرة الأولى: دليل للأهل',
'The moment a parent first hears their child''s diagnosis can feel like the ground shifting. This is a gentle guide for those early, overwhelming days.',
'لحظة سماع الأهل تشخيص طفلهم للمرة الأولى قد تبدو وكأن الأرض تميد تحتهم. هذا دليل لطيف لتلك الأيام الأولى المربكة.',
'<p>You may remember the exact room. The chair you were sitting in. The way the words arrived, clinical and quiet, and seemed to rearrange the future you had imagined for your child. If you are a parent who has just heard a diagnosis, we want to begin by saying something simple: what you are feeling is normal, and you are not alone.</p><h2>Give yourself permission to grieve</h2><p>Many parents feel guilty about their first reaction. They expected to feel only love, and instead they felt fear, grief, even anger. Please know that this does not make you a bad parent. You are not grieving your child. You are grieving the imagined future you had quietly built, and letting go of that picture is a real loss that deserves to be honoured, not hidden.</p><p>Let yourself feel it. Cry if you need to. Sit with it. The love beneath the grief has not gone anywhere, and in time it will surface again, steadier and clearer than before.</p><blockquote>A diagnosis is a description, not a destiny. It tells you something about your child. It does not tell you everything, and it certainly does not tell you the end of the story.</blockquote><h2>Be careful where you look</h2><p>In the first overwhelming days, many parents turn to the internet and search the diagnosis late into the night. We understand the impulse, but we gently caution against it. The internet collects worst cases and frightening statistics, and it knows nothing of your particular child. Your son or daughter is not a diagnosis. They are a person, with their own pace, their own strengths, their own surprises still to come.</p><p>Seek information, yes, but seek it from people who will actually meet your child: therapists, teachers, and other parents who have walked this road. They will give you something the internet cannot, which is realistic hope grounded in real children.</p><h2>Take the first small step</h2><p>You do not need a five-year plan today. You need only the next small step. Often that step is simply reaching out, to an organisation like ours, to a parent support group, to a professional who can help you understand what you are seeing. You do not have to carry this alone, and you were never meant to.</p><p>And hold on to this: the children we have the privilege of working with constantly exceed the limits others placed on them. The parents who felt this same fear now watch their children laugh, learn, and grow in ways they once thought impossible. The road ahead is real, and it has hard days. But it also has joy, pride, and milestones you cannot yet imagine. Your child is still your child, whole and worthy of every hope, and the journey, for all its difficulty, is one you can walk.</p>',
'<p>قد تتذكر الغرفة بالضبط، والكرسي الذي كنت تجلس عليه، وكيف وصلت الكلمات هادئةً سريرية، فبدت وكأنها تعيد ترتيب المستقبل الذي تخيّلته لطفلك. إن كنت والدًا سمع تشخيصًا للتو، فنريد أن نبدأ بقول شيء بسيط: ما تشعر به طبيعي، ولست وحدك.</p><h2>اسمح لنفسك بالحزن</h2><p>يشعر كثير من الأهل بالذنب حيال ردّة فعلهم الأولى. توقّعوا أن يشعروا بالحب وحده، فإذا بهم يشعرون بالخوف والحزن وربما الغضب. اعلم أن هذا لا يجعلك أبًا سيئًا. أنت لا تحزن على طفلك، بل على المستقبل المتخيَّل الذي بنيته في صمت، والتخلّي عن تلك الصورة خسارة حقيقية تستحق أن تُكرَّم لا أن تُخفى.</p><p>دع نفسك تشعر بها. ابكِ إن احتجت. اجلس مع هذا الشعور. فالحب الكامن تحت الحزن لم يذهب إلى أي مكان، وسيطفو من جديد في حينه، أرسخ وأوضح من ذي قبل.</p><blockquote>التشخيص وصفٌ لا قَدَر. يخبرك شيئًا عن طفلك، لكنه لا يخبرك كل شيء، وهو قطعًا لا يخبرك نهاية القصة.</blockquote><h2>انتبه أين تبحث</h2><p>في الأيام الأولى المربكة، يلجأ كثير من الأهل إلى الإنترنت ليبحثوا عن التشخيص حتى ساعات متأخرة من الليل. نتفهّم هذا الدافع، لكننا نحذّر منه برفق. فالإنترنت يجمع أسوأ الحالات وأكثر الإحصاءات إخافة، ولا يعرف شيئًا عن طفلك بالذات. ابنك أو ابنتك ليس تشخيصًا، بل إنسان له وتيرته الخاصة، ونقاط قوته، ومفاجآته التي لم تأتِ بعد.</p><p>اطلب المعلومة، نعم، لكن اطلبها ممن سيلتقون طفلك فعلًا: المعالجين والمعلمين والأهل الآخرين الذين ساروا هذا الدرب. سيمنحونك ما لا يقدر الإنترنت على منحه: أملًا واقعيًا متجذّرًا في أطفال حقيقيين.</p><h2>اخطُ الخطوة الصغيرة الأولى</h2><p>لا تحتاج اليوم إلى خطة لخمس سنوات، بل إلى الخطوة الصغيرة التالية فحسب. وكثيرًا ما تكون تلك الخطوة مجرد مدّ اليد: إلى مؤسسة مثل مؤسستنا، أو إلى مجموعة دعم للأهل، أو إلى مختصّ يساعدك على فهم ما تراه. لست مضطرًا لحمل هذا وحدك، ولم يكن يُراد لك ذلك يومًا.</p><p>وتمسّك بهذا: الأطفال الذين نحظى بشرف العمل معهم يتجاوزون باستمرار الحدود التي وضعها لهم الآخرون. والأهل الذين عاشوا الخوف ذاته يرون الآن أطفالهم يضحكون ويتعلمون وينمون بطرق ظنّوها يومًا مستحيلة. الطريق أمامك حقيقي، وفيه أيام صعبة، لكن فيه أيضًا فرحًا وفخرًا ومحطات لا تستطيع تخيّلها بعد. طفلك ما زال طفلك، كاملًا جديرًا بكل أمل، والرحلة، على صعوبتها، رحلة تستطيع أن تخطوها.</p>',
'family', NULL, 0, 1, 6),

('speech-without-words-the-power-of-alternative-communication',
'Speech without words: the power of alternative communication',
'كلامٌ بلا كلمات: قوة التواصل البديل',
'Not every child will speak with their voice. But every child has something to say. Alternative communication gives that voice a way to be heard.',
'ليس كل طفل سينطق بصوته، لكن لكل طفل ما يقوله. والتواصل البديل يمنح ذلك الصوت طريقًا ليُسمَع.',
'<p>Imagine knowing exactly what you want to say, having thoughts, needs, jokes, and feelings, and having no way to get them out. For some children, this is daily reality. Their minds are full and active, but the usual bridge between thought and the world, spoken language, has not formed in the usual way. The most important thing we can tell families is this: speech and communication are not the same thing, and the absence of one does not mean the absence of the other.</p><h2>Communication is a right, not a reward</h2><p>For too long, a damaging idea persisted: that a child must first prove certain skills before being given tools to communicate. We reject this completely. Communication is a fundamental human right, and it is also the foundation on which nearly everything else is built. A child who can express a need, make a choice, or refuse something is a child gaining control over their own life.</p><blockquote>When a child has no way to communicate, behaviour becomes their language. Give them a real way to be heard, and so much frustration simply dissolves.</blockquote><p>This last point matters enormously for families. Many of the most distressing behaviours we see, the meltdowns, the aggression, the withdrawal, are not defiance. They are communication by a child who has run out of other options. When we provide a genuine means of expression, parents often describe it as the moment their child finally came into view.</p><h2>What alternative communication looks like</h2><p>Augmentative and alternative communication, often shortened to AAC, is a broad family of tools. For one child it may be a board of pictures they point to. For another it may be a simple set of gestures or signs. For another it may be a tablet that speaks aloud the words they select. The right system depends entirely on the child, and finding it is careful, individual work.</p><p>A persistent fear among parents is that using these tools will stop their child from ever speaking. The evidence reassures us firmly otherwise. Giving a child a reliable way to communicate does not suppress speech; for many children it actually supports the development of spoken language, because it lowers frustration and makes communication rewarding rather than exhausting.</p><h2>Every voice deserves to be heard</h2><p>When a non-speaking child uses a communication device to tell their mother they love her for the first time, the room changes. We have witnessed this, and it never loses its power. In that instant, every assumption about what the child understood, felt, and carried inside is gloriously overturned.</p><p>Our commitment is simple and unwavering: we will not decide for any child that they have nothing to say. We will keep searching for the method, the tool, the bridge that lets each child reach the rest of us. Because a voice is not only the sound from a throat. A voice is a person, insisting on being known, and every person deserves that.</p>',
'<p>تخيّل أنك تعرف تمامًا ما تريد قوله، ولديك أفكار وحاجات ونكات ومشاعر، ولا تملك أي وسيلة لإخراجها. بالنسبة لبعض الأطفال، هذا واقع يومي. عقولهم ممتلئة ونشطة، لكن الجسر المعتاد بين الفكرة والعالم، أي اللغة المنطوقة، لم يتشكّل بالطريقة المألوفة. وأهم ما نقوله للأسر هو: النطق والتواصل ليسا الشيء نفسه، وغياب أحدهما لا يعني غياب الآخر.</p><h2>التواصل حقّ لا مكافأة</h2><p>طويلًا استمرّت فكرة مؤذية مفادها أن على الطفل أن يثبت مهارات معينة أولًا قبل أن يُمنح أدوات التواصل. ونحن نرفض ذلك رفضًا تامًا. فالتواصل حقّ إنساني أساسي، وهو كذلك الأساس الذي يُبنى عليه كل شيء تقريبًا. والطفل القادر على التعبير عن حاجة، أو اتخاذ خيار، أو رفض أمرٍ، طفلٌ يكتسب سيطرة على حياته.</p><blockquote>حين لا يملك الطفل وسيلة للتواصل، يصبح سلوكه لغته. امنحه طريقًا حقيقيًا ليُسمَع، فيتلاشى قدر كبير من الإحباط.</blockquote><p>وهذه النقطة الأخيرة بالغة الأهمية للأسر. فكثير من أكثر السلوكيات إيلامًا التي نراها، من نوبات الانفعال والعدوانية والانسحاب، ليست تمرّدًا، بل تواصل من طفل نفدت لديه الخيارات الأخرى. وحين نوفّر وسيلة تعبير حقيقية، يصف الأهل ذلك كثيرًا بأنه اللحظة التي ظهر فيها طفلهم أخيرًا.</p><h2>كيف يبدو التواصل البديل</h2><p>التواصل المعزِّز والبديل، الذي يُختصر غالبًا إلى "تواصل بديل"، أسرة واسعة من الأدوات. فلطفل قد يكون لوحًا من الصور يشير إليها، ولآخر مجموعة بسيطة من الإيماءات أو الإشارات، ولثالث جهازًا لوحيًا ينطق بصوت عالٍ الكلمات التي يختارها. والنظام الصحيح يعتمد كليًا على الطفل، وإيجاده عمل دقيق فردي.</p><p>ومن المخاوف الراسخة لدى الأهل أن استخدام هذه الأدوات سيمنع طفلهم من النطق يومًا. لكن الأدلة تطمئننا بثبات إلى العكس. فمنح الطفل وسيلة موثوقة للتواصل لا يكبت النطق، بل يدعم لدى كثير من الأطفال نموّ اللغة المنطوقة فعلًا، لأنه يخفّف الإحباط ويجعل التواصل مجزيًا لا مرهقًا.</p><h2>كل صوت يستحق أن يُسمَع</h2><p>حين يستخدم طفل غير ناطق جهاز تواصل ليقول لأمه إنه يحبها للمرة الأولى، تتغير الغرفة. شهدنا ذلك، ولا يفقد أثره أبدًا. ففي تلك اللحظة، ينقلب كل افتراض عمّا فهمه الطفل وشعر به وحمله في داخله انقلابًا بهيجًا.</p><p>التزامنا بسيط وثابت: لن نقرّر عن أي طفل أن لا شيء لديه يقوله. سنواصل البحث عن الأسلوب والأداة والجسر الذي يتيح لكل طفل أن يصل إلينا. لأن الصوت ليس مجرد رنين يخرج من حنجرة، بل هو إنسان يصرّ على أن يُعرَف، وكل إنسان يستحق ذلك.</p>',
'therapy', NULL, 0, 1, 6),

('why-representation-in-stories-matters-for-disability',
'Why representation in stories matters for disability',
'لماذا يهمّ حضور الإعاقة في الحكايات',
'Children learn who belongs in the world from the stories they are told. When disability is absent from those stories, a quiet message is sent.',
'يتعلّم الأطفال من يستحق مكانًا في العالم من الحكايات التي تُروى لهم. وحين تغيب الإعاقة عن تلك الحكايات، تُرسَل رسالة صامتة.',
'<p>Think of the books a child grows up with, the cartoons they watch, the characters they pretend to be. Now ask a quieter question: how many of those characters had a disability? For most children, the honest answer is almost none. This absence is not neutral. It teaches something, and what it teaches matters more than we often realise.</p><h2>The mirror and the window</h2><p>Stories do two things for children. They act as mirrors, letting a child see themselves reflected and affirmed, and as windows, letting a child glimpse lives different from their own. A child with a disability who never sees a character like themselves in a beloved story learns, without anyone saying a word, that people like them are not part of the world worth telling stories about.</p><p>And the children without disabilities are shaped too. When they never encounter disability in their stories, difference becomes strange, even frightening, when they finally meet it in real life. But when a disabled character is simply part of the cast, going on adventures, having friends, being brave or funny or kind, those children grow up with an instinct that says: this is normal, this person belongs.</p><blockquote>A child who never sees someone like themselves in a story may quietly conclude that their story does not matter. We refuse to let any child reach that conclusion.</blockquote><h2>Beyond the inspirational and the tragic</h2><p>When disability does appear in stories, it is too often flattened into one of two shapes. The tragic figure, defined entirely by suffering, or the inspirational figure, whose only purpose is to make others feel grateful or moved. Both are cages. Both reduce a full human being to a single function in someone else''s story.</p><p>What we long for is something far simpler and far more radical: disabled characters who are simply people. Who have flaws and favourite foods, who get into arguments and tell jokes, whose disability is part of them but not the whole of them. This is how disabled children actually live, and it is how their stories deserve to be told.</p><h2>Why we tell these stories</h2><p>This is part of why an organisation like ours shares stories at all. Every time we tell the story of a real child, we are gently widening the circle of who gets to be seen as fully human, fully present, fully part of the community. We are placing children who are too often invisible firmly into view.</p><p>Representation is not a luxury layered on top of the real work. It is the work, because the way a society imagines its members shapes how it treats them. A child who grows up seeing disability woven naturally into the stories of their culture will become an adult for whom inclusion is not an effort but an instinct. That is the world we are helping to write, one story at a time.</p>',
'<p>فكّر في الكتب التي ينشأ عليها الطفل، والرسوم التي يشاهدها، والشخصيات التي يتقمّصها. ثم اطرح سؤالًا أهدأ: كم من تلك الشخصيات كان لديها إعاقة؟ بالنسبة لأكثر الأطفال، الجواب الصادق: لا أحد تقريبًا. وهذا الغياب ليس محايدًا، بل يعلّم شيئًا، وما يعلّمه أهم مما ندرك في الغالب.</p><h2>المرآة والنافذة</h2><p>تفعل الحكايات أمرين للأطفال. فهي مرايا تتيح للطفل أن يرى نفسه منعكسًا ومُثبَتًا، ونوافذ تتيح له أن يلمح حيوات تختلف عن حياته. والطفل ذو الإعاقة الذي لا يرى قط شخصية تشبهه في حكاية محبوبة، يتعلّم دون أن ينطق أحد بكلمة أن أمثاله ليسوا جزءًا من العالم الجدير بأن تُروى عنه الحكايات.</p><p>والأطفال غير ذوي الإعاقة يتشكّلون كذلك. فحين لا يصادفون الإعاقة في حكاياتهم، يصير الاختلاف غريبًا بل مخيفًا حين يلتقونه أخيرًا في الواقع. أما حين تكون الشخصية ذات الإعاقة جزءًا عاديًا من الحكاية، تخوض المغامرات ولها أصدقاء وتكون شجاعة أو طريفة أو طيبة، فينشأ هؤلاء الأطفال وفي داخلهم حدسٌ يقول: هذا طبيعي، وهذا الشخص ينتمي.</p><blockquote>الطفل الذي لا يرى أحدًا يشبهه في حكاية قد يستنتج بهدوء أن حكايته لا تهمّ. ونحن نأبى أن يبلغ أي طفل هذا الاستنتاج.</blockquote><h2>أبعد من المُلهِم والمأساوي</h2><p>وحين تظهر الإعاقة في الحكايات، كثيرًا ما تُختزل في أحد شكلين: الشخصية المأساوية المعرَّفة بالكامل بالمعاناة، أو الشخصية المُلهِمة التي لا غرض لها سوى أن تجعل الآخرين يشعرون بالامتنان أو التأثر. وكلاهما قفص، وكلاهما يختزل إنسانًا كاملًا في وظيفة واحدة داخل حكاية شخص آخر.</p><p>وما نتوق إليه أبسط من ذلك وأكثر جذرية: شخصيات ذات إعاقة هي ببساطة أشخاص. لها عيوب وأطعمة مفضّلة، تتشاجر وتلقي النكات، وإعاقتها جزء منها لا كلّها. هكذا يعيش الأطفال ذوو الإعاقة فعلًا، وهكذا تستحق حكاياتهم أن تُروى.</p><h2>لماذا نروي هذه الحكايات</h2><p>هذا جزء من سبب مشاركة مؤسسة مثل مؤسستنا للحكايات أصلًا. ففي كل مرة نروي فيها قصة طفل حقيقي، نوسّع برفق دائرة من يُرى إنسانًا كاملًا حاضرًا جزءًا من المجتمع. إننا نضع أطفالًا كثيرًا ما يكونون غير مرئيين في قلب المشهد.</p><p>الحضور في الحكايات ليس ترفًا يُضاف فوق العمل الحقيقي، بل هو العمل نفسه، لأن الطريقة التي يتخيّل بها المجتمع أبناءه تصوغ كيف يعاملهم. فالطفل الذي ينشأ على رؤية الإعاقة منسوجة بطبيعية في حكايات ثقافته، سيصير راشدًا لا يكون الدمج عنده جهدًا بل حدسًا. هذا هو العالم الذي نساعد على كتابته، حكايةً حكاية.</p>',
'community', NULL, 0, 1, 6),

('teachers-as-advocates-classrooms-as-engines-of-change',
'Teachers as advocates: when classrooms become engines of change',
'المعلمون مدافعون: حين تصبح الصفوف محرّكات للتغيير',
'A single teacher who believes in a child can alter the course of a life. Across a community, teachers who advocate become a force that changes everything.',
'معلّم واحد يؤمن بطفل قادر على أن يغيّر مسار حياة. وعلى امتداد مجتمع، يصبح المعلمون المدافعون قوةً تغيّر كل شيء.',
'<p>Ask adults who succeeded against the odds to name the people who changed their lives, and again and again you will hear the same answer: a teacher. There was someone who saw them clearly, believed in them stubbornly, and refused to accept the limits others assumed. For children with disabilities, such a teacher is not a luxury. They can be the difference between a life of exclusion and a life of possibility.</p><h2>More than instruction</h2><p>We often imagine a teacher''s job as the transfer of knowledge: lessons delivered, exams marked. But the deepest work of teaching is something else entirely. It is seeing a child, truly seeing them, recognising their potential, and helping them recognise it in themselves. For a child whom the world has been quick to underestimate, being genuinely seen by a teacher can be transformative.</p><blockquote>A teacher who believes in a child gives that child permission to believe in themselves. Few forces in a young life are stronger than that.</blockquote><p>This is why we invest so deeply in teachers. When we train an educator in inclusive methods, we are not reaching one child. We are reaching every child that teacher will encounter across an entire career, and every colleague they will quietly influence along the way.</p><h2>From the classroom to the community</h2><p>Teachers occupy a unique position. They sit at the meeting point of children, families, schools, and the wider community, and this gives their voice a particular power. When a respected teacher speaks up for a child with a disability, others listen in a way they might not listen to anyone else. A teacher who advocates can change a school''s policy, soften a sceptical parent, and shift the assumptions of an entire community.</p><p>We have watched this happen. A teacher who once doubted whether a child with a disability belonged in their classroom becomes, after seeing that child learn, the school''s most passionate champion of inclusion. They convince colleagues. They reassure anxious families. They become, in the truest sense, advocates, and their advocacy carries a credibility that no outside organisation ever could.</p><h2>Standing with teachers</h2><p>None of this is to place an impossible burden on teachers, who already carry so much, often with too little support, especially here, in a context shaped by years of hardship. Our role is not to demand more of them, but to stand beside them: to offer training, practical tools, and the steady reassurance that they are not alone in this work.</p><p>When we equip and support teachers, we are investing in the most powerful engine of change a community has. A classroom led by a teacher who advocates is more than a place of learning. It is a place where a child discovers they are capable, where families find hope, and where a whole community slowly learns to see every child as belonging. That is the quiet revolution we are building, one classroom and one teacher at a time.</p>',
'<p>اسأل راشدين نجحوا رغم كل الظروف أن يسمّوا من غيّروا حياتهم، فستسمع المرة تلو المرة الجواب ذاته: معلّم. كان هناك من رآهم بوضوح، وآمن بهم بعناد، ورفض أن يقبل الحدود التي افترضها الآخرون. وبالنسبة للأطفال ذوي الإعاقة، مثل هذا المعلم ليس ترفًا، بل قد يكون الفرق بين حياة إقصاء وحياة إمكان.</p><h2>أكثر من تلقين</h2><p>كثيرًا ما نتخيّل عمل المعلم نقلًا للمعرفة: دروس تُلقى وامتحانات تُصحَّح. لكن أعمق عمل في التعليم شيء آخر تمامًا. إنه أن يرى المعلم الطفل، أن يراه حقًا، وأن يدرك إمكاناته، ويعينه على إدراكها في نفسه. وبالنسبة لطفل سارع العالم إلى التقليل من شأنه، فإن أن يراه معلّم رؤية حقيقية قد يكون أمرًا يقلب حياته.</p><blockquote>المعلم الذي يؤمن بطفل يمنحه إذنًا بأن يؤمن بنفسه، وقليل من القوى في حياة صغيرة أشدّ أثرًا من ذلك.</blockquote><p>لهذا نستثمر في المعلمين استثمارًا عميقًا. فحين ندرّب معلمًا على الأساليب الدامجة، لا نصل إلى طفل واحد، بل إلى كل طفل سيلتقيه ذلك المعلم على امتداد مسيرته كلها، وكل زميل سيؤثر فيه بهدوء على الطريق.</p><h2>من الصف إلى المجتمع</h2><p>يحتل المعلمون موقعًا فريدًا. فهم يجلسون عند ملتقى الأطفال والأسر والمدارس والمجتمع الأوسع، وهذا يمنح أصواتهم قوة خاصة. فحين يرفع معلّم محترَم صوته من أجل طفل ذي إعاقة، يصغي الآخرون بطريقة قد لا يصغون بها لأحد سواه. والمعلم المدافع قادر على تغيير سياسة مدرسة، وتليين موقف والد متشكّك، وتحويل تصورات مجتمع بأكمله.</p><p>وقد شهدنا حدوث ذلك. فمعلّم شكّ يومًا في انتماء طفل ذي إعاقة إلى صفه، يصير بعد أن يراه يتعلم أشدّ المدافعين عن الدمج في المدرسة. يقنع الزملاء، ويطمئن الأسر القلقة، ويصبح بأصدق معنى مدافعًا، وحجّته تحمل مصداقية لا تقدر عليها أي جهة خارجية.</p><h2>أن نقف مع المعلمين</h2><p>وليس في هذا تحميل المعلمين عبئًا مستحيلًا، فهم يحملون الكثير أصلًا، وكثيرًا بدعم أقل مما ينبغي، خصوصًا هنا، في سياق صاغته سنوات من المشقّة. ودورنا ليس أن نطلب منهم المزيد، بل أن نقف إلى جانبهم: نقدّم التدريب والأدوات العملية والطمأنينة الثابتة بأنهم ليسوا وحدهم في هذا العمل.</p><p>وحين نجهّز المعلمين وندعمهم، فإننا نستثمر في أقوى محرّك للتغيير يملكه أي مجتمع. فالصف الذي يقوده معلّم مدافع أكثر من مكان للتعلم. إنه مكان يكتشف فيه الطفل أنه قادر، وتجد فيه الأسر الأمل، ويتعلم فيه مجتمع بأكمله شيئًا فشيئًا أن يرى كل طفل منتميًا. هذه هي الثورة الهادئة التي نبنيها، صفًّا صفًّا، ومعلمًا معلمًا.</p>',
'education', NULL, 0, 1, 6);
