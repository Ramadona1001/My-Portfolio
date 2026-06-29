/**
 * Alex Morgan Portfolio — Main JavaScript
 * Handles: i18n, animations, interactions, and UI behavior
 */

(function () {
  'use strict';

  /* ==========================================================================
     TRANSLATIONS — English & Arabic
     ========================================================================== */
  const detailI18n = (typeof window !== 'undefined' && window.DETAIL_I18N) ? window.DETAIL_I18N : { en: {}, ar: {} };

  const translations = {
    en: Object.assign({
      'loader.init': '// initializing developer environment',
      'loader.status': 'Compiling modules...',
      'loader.status2': 'Loading dependencies...',
      'loader.status3': 'Optimizing performance...',
      'loader.status4': 'Welcome, Ramadona ✓',
      'nav.home': 'Home',
      'nav.about': 'About',
      'nav.services': 'Services',
      'nav.skills': 'Skills',
      'nav.portfolio': 'Portfolio',
      'nav.experience': 'Experience',
      'nav.pricing': 'Pricing',
      'nav.blog': 'Blog',
      'nav.contact': 'Contact',
      'nav.menu': 'Menu',
      'nav.hire': 'Hire Me',
      'hero.badge': 'Available for Freelance Projects',
      'hero.greeting': "Hi, I'm",
      'hero.description': 'I craft premium digital experiences that drive conversions, delight users, and scale with your business. Let\'s build something extraordinary together.',
      'hero.hireBtn': 'Hire Me',
      'hero.cvBtn': 'Download CV',
      'hero.scroll': 'Scroll Down',
      'hero.typing': ['Full-Stack Developer', 'UI/UX Designer', 'Digital Strategist', 'Freelance Consultant'],
      'about.badge': 'About Me',
      'about.title': 'Crafting Digital Excellence Since 2015',
      'about.subtitle': 'Passionate about turning complex problems into elegant, user-centered solutions.',
      'about.heading': 'Your Partner in Digital Transformation',
      'about.bio1': 'I\'m a full-stack developer and digital strategist with over a decade of experience building award-winning web applications for startups, agencies, and Fortune 500 companies. My approach combines technical excellence with conversion-focused design.',
      'about.bio2': 'From concept to launch, I deliver scalable solutions that not only look stunning but perform exceptionally — optimized for speed, SEO, and user engagement.',
      'about.highlight1': '150+ successful projects delivered globally',
      'about.highlight2': 'Expert in React, Node.js, and cloud architecture',
      'about.highlight3': 'Certified UI/UX designer with marketing expertise',
      'about.highlight4': 'Agile methodology with transparent communication',
      'about.cta': 'Let\'s Work Together',
      'about.yearsExp': 'Years Experience',
      'stats.projects': 'Projects Completed',
      'stats.clients': 'Happy Clients',
      'stats.awards': 'Awards Won',
      'stats.coffee': 'Cups of Coffee',
      'services.badge': 'Services',
      'services.title': 'Solutions That Drive Results',
      'services.subtitle': 'End-to-end digital services designed to elevate your brand and maximize ROI.',
      'services.web.title': 'Web Development',
      'services.web.desc': 'Blazing-fast, scalable web applications built with modern frameworks. From landing pages to complex SaaS platforms.',
      'services.web.f1': 'React & Next.js Applications',
      'services.web.f2': 'RESTful & GraphQL APIs',
      'services.web.f3': 'Performance Optimization',
      'services.design.title': 'UI/UX Design',
      'services.design.desc': 'Stunning interfaces that convert visitors into customers. User research, wireframing, and pixel-perfect design.',
      'services.design.f1': 'User Research & Testing',
      'services.design.f2': 'Wireframes & Prototypes',
      'services.design.f3': 'Design Systems',
      'services.seo.title': 'SEO & Marketing',
      'services.seo.desc': 'Dominate search rankings and grow your audience. Technical SEO, content strategy, and analytics-driven campaigns.',
      'services.seo.f1': 'Technical SEO Audits',
      'services.seo.f2': 'Content Strategy',
      'services.seo.f3': 'Analytics & Reporting',
      'services.mobile.title': 'Mobile Development',
      'services.mobile.desc': 'Cross-platform mobile apps that deliver native performance. React Native and Progressive Web Apps.',
      'services.mobile.f1': 'React Native Apps',
      'services.mobile.f2': 'Progressive Web Apps',
      'services.mobile.f3': 'App Store Optimization',
      'services.cloud.title': 'Cloud & DevOps',
      'services.cloud.desc': 'Reliable infrastructure that scales with demand. AWS, Docker, CI/CD pipelines, and monitoring.',
      'services.cloud.f1': 'AWS & Azure Deployment',
      'services.cloud.f2': 'Docker & Kubernetes',
      'services.cloud.f3': 'CI/CD Automation',
      'services.consulting.title': 'Tech Consulting',
      'services.consulting.desc': 'Strategic guidance for your digital roadmap. Architecture reviews, team mentoring, and technology selection.',
      'services.consulting.f1': 'Architecture Reviews',
      'services.consulting.f2': 'Team Training',
      'services.consulting.f3': 'Tech Stack Planning',
      'services.learnMore': 'Learn More',
      'skills.badge': 'Skills',
      'skills.title': 'Technical & Creative Expertise',
      'skills.subtitle': 'A diverse skill set honed through years of real-world project experience.',
      'skills.technical': 'Technical Skills',
      'skills.soft': 'Soft Skills',
      'skills.communication': 'Communication',
      'skills.problem': 'Problem Solving',
      'skills.leadership': 'Leadership',
      'skills.creativity': 'Creativity',
      'skills.time': 'Time Management',
      'skills.adaptability': 'Adaptability',
      'portfolio.badge': 'Portfolio',
      'portfolio.title': 'Featured Projects',
      'portfolio.subtitle': 'A curated selection of my best work across industries and technologies.',
      'portfolio.seeMore': 'See More Projects',
      'portfolio.filter.all': 'All',
      'portfolio.filter.web': 'Web App',
      'portfolio.filter.design': 'Design',
      'portfolio.filter.mobile': 'Mobile',
      'portfolio.p1.desc': 'Real-time financial analytics dashboard with AI-powered insights for enterprise clients.',
      'portfolio.p2.desc': 'Premium e-commerce platform with immersive 3D product visualization and seamless checkout.',
      'portfolio.p3.desc': 'Cross-platform health tracking app with wearable integration and personalized wellness plans.',
      'portfolio.p4.desc': 'Enterprise SaaS collaboration platform with real-time editing and advanced permissions.',
      'portfolio.p5.desc': 'Creative portfolio platform for artists with gallery management and commission booking.',
      'portfolio.p6.desc': 'On-demand food delivery app with real-time tracking, AI recommendations, and loyalty rewards.',
      'testimonials.badge': 'Testimonials',
      'testimonials.title': 'What Clients Say',
      'testimonials.subtitle': 'Trusted by industry leaders worldwide. Here\'s what they have to say.',
      'testimonials.t1.text': '"Alex transformed our outdated platform into a modern, high-converting SaaS product. Revenue increased 340% within six months. His attention to detail and strategic thinking are unmatched."',
      'testimonials.t1.role': 'CEO, TechVentures Inc.',
      'testimonials.t2.text': '"Working with Alex was a game-changer for our startup. He delivered a pixel-perfect MVP in record time, and his SEO expertise helped us rank #1 for our target keywords within 3 months."',
      'testimonials.t2.role': 'Founder, GrowthLab',
      'testimonials.t3.text': '"The most professional freelancer I\'ve ever worked with. Alex\'s communication is exceptional, deadlines are always met, and the quality of work consistently exceeds expectations. Highly recommended!"',
      'testimonials.t3.role': 'Marketing Director, BrandForge',
      'experience.badge': 'Experience',
      'experience.title': 'My Journey',
      'experience.subtitle': 'A timeline of my professional growth and educational background.',
      'experience.e1.title': 'Senior Full-Stack Developer',
      'experience.e1.desc': 'Leading complex web projects for global clients. Specializing in SaaS platforms, e-commerce, and digital transformation initiatives.',
      'experience.e2.title': 'Lead Frontend Developer',
      'experience.e2.desc': 'Led a team of 8 developers building enterprise React applications. Implemented design systems and improved performance by 60%.',
      'experience.e3.title': 'Full-Stack Developer',
      'experience.e3.desc': 'Developed 40+ client websites and web applications. Introduced modern JavaScript frameworks and agile workflows.',
      'experience.e4.title': 'Junior Web Developer',
      'experience.e4.desc': 'Built responsive websites and learned modern development practices. Contributed to 15+ startup MVPs.',
      'experience.edu.title': 'B.S. Computer Science',
      'experience.edu.school': 'Stanford University',
      'experience.edu.desc': 'Graduated with honors. Focus on software engineering, human-computer interaction, and entrepreneurship.',
      'pricing.badge': 'Pricing',
      'pricing.title': 'Transparent Pricing Plans',
      'pricing.subtitle': 'Choose the perfect plan for your project. No hidden fees, satisfaction guaranteed.',
      'pricing.starter.title': 'Starter',
      'pricing.starter.desc': 'Perfect for small projects and landing pages',
      'pricing.starter.f1': 'Single Page Website',
      'pricing.starter.f2': 'Responsive Design',
      'pricing.starter.f3': 'Basic SEO Setup',
      'pricing.starter.f4': '2 Revisions',
      'pricing.starter.f5': '7-Day Delivery',
      'pricing.starter.f6': 'CMS Integration',
      'pricing.pro.title': 'Professional',
      'pricing.pro.desc': 'Ideal for growing businesses and startups',
      'pricing.pro.f1': 'Multi-Page Website (up to 10)',
      'pricing.pro.f2': 'Custom UI/UX Design',
      'pricing.pro.f3': 'Advanced SEO & Analytics',
      'pricing.pro.f4': 'CMS Integration',
      'pricing.pro.f5': '5 Revisions',
      'pricing.pro.f6': '14-Day Delivery',
      'pricing.enterprise.title': 'Enterprise',
      'pricing.enterprise.desc': 'Full-scale solutions for complex requirements',
      'pricing.enterprise.f1': 'Full Web Application',
      'pricing.enterprise.f2': 'Custom Backend & API',
      'pricing.enterprise.f3': 'Cloud Deployment',
      'pricing.enterprise.f4': 'Unlimited Revisions',
      'pricing.enterprise.f5': '30-Day Support',
      'pricing.enterprise.f6': 'Priority Delivery',
      'pricing.popular': 'Most Popular',
      'pricing.perProject': '/ project',
      'pricing.getStarted': 'Get Started',
      'blog.badge': 'Blog',
      'blog.title': 'Latest Insights',
      'blog.subtitle': 'Thoughts on development, design, and digital marketing strategies.',
      'blog.cat.dev': 'Development',
      'blog.cat.design': 'Design',
      'blog.cat.seo': 'SEO',
      'blog.a1.title': '10 Web Performance Tips for 2026',
      'blog.a1.desc': 'Discover cutting-edge techniques to achieve perfect Core Web Vitals scores and deliver lightning-fast user experiences.',
      'blog.a2.title': 'UI Design Trends Shaping SaaS in 2026',
      'blog.a2.desc': 'From glassmorphism to AI-powered interfaces — explore the design patterns driving conversion rates higher.',
      'blog.a3.title': 'SEO Strategies Every Freelancer Needs',
      'blog.a3.desc': 'Learn how to optimize your portfolio, attract high-value clients, and dominate local and global search results.',
      'blog.readMore': 'Read More',
      'contact.badge': 'Contact',
      'contact.title': 'Let\'s Build Something Great',
      'contact.subtitle': 'Ready to start your project? Get in touch and let\'s discuss how I can help you succeed.',
      'contact.email': 'Email',
      'contact.phone': 'Phone',
      'contact.location': 'Location',
      'contact.follow': 'Follow Me',
      'contact.form.name': 'Full Name',
      'contact.form.namePlaceholder': 'John Doe',
      'contact.form.email': 'Email Address',
      'contact.form.emailPlaceholder': 'john@example.com',
      'contact.form.phone': 'Phone Number',
      'contact.form.phonePlaceholder': '+1 (555) 000-0000',
      'contact.form.subject': 'Subject',
      'contact.form.subjectDefault': 'Select a subject',
      'contact.form.subjectWeb': 'Web Development',
      'contact.form.subjectDesign': 'UI/UX Design',
      'contact.form.subjectSeo': 'SEO & Marketing',
      'contact.form.subjectConsulting': 'Consulting',
      'contact.form.subjectOther': 'Other',
      'contact.form.message': 'Your Message',
      'contact.form.messagePlaceholder': 'Tell me about your project...',
      'contact.form.submit': 'Send Message',
      'contact.form.success': 'Thank you! Your message has been sent successfully. I\'ll get back to you within 24 hours.',
      'contact.form.error': 'Please fill in all required fields correctly.',
      'footer.desc': 'Crafting premium digital experiences that transform businesses and delight users worldwide.',
      'footer.newsletter.label': 'Email for newsletter',
      'footer.newsletter.placeholder': 'your@email.com',
      'footer.newsletter.success': 'Successfully subscribed to the newsletter!',
      'footer.quickLinks': 'Quick Links',
      'footer.services': 'Services',
      'footer.contactInfo': 'Contact Info',
      'footer.rights': 'All rights reserved.',
      'footer.privacy': 'Privacy Policy',
      'footer.terms': 'Terms of Service'
    }, detailI18n.en),
    ar: Object.assign({
      'loader.init': '// تهيئة بيئة المطور',
      'loader.status': 'جاري تجميع الوحدات...',
      'loader.status2': 'جاري تحميل التبعيات...',
      'loader.status3': 'جاري تحسين الأداء...',
      'loader.status4': 'مرحباً Ramadona ✓',
      'nav.home': 'الرئيسية',
      'nav.about': 'من أنا',
      'nav.services': 'الخدمات',
      'nav.skills': 'المهارات',
      'nav.portfolio': 'الأعمال',
      'nav.experience': 'الخبرات',
      'nav.pricing': 'الأسعار',
      'nav.blog': 'المدونة',
      'nav.contact': 'تواصل',
      'nav.menu': 'القائمة',
      'nav.hire': 'وظّفني',
      'hero.badge': 'متاح للمشاريع الحرة',
      'hero.greeting': 'مرحباً، أنا',
      'hero.description': 'أصمم تجارب رقمية متميزة تزيد التحويلات وتسعد المستخدمين وتنمو مع عملك. لنبني ش something extraordinary together.',
      'hero.hireBtn': 'وظّفني',
      'hero.cvBtn': 'تحميل السيرة الذاتية',
      'hero.scroll': 'مرر للأسفل',
      'hero.typing': ['مطور Full-Stack', 'مصمم UI/UX', 'استراتيجي رقمي', 'مستشار مستقل'],
      'about.badge': 'من أنا',
      'about.title': 'صناعة التميز الرقمي منذ 2015',
      'about.subtitle': 'شغوف بتحويل المشكلات المعقدة إلى حلول أنيقة تركز على المستخدم.',
      'about.heading': 'شريكك في التحول الرقمي',
      'about.bio1': 'أنا مطور full-stack واستراتيجي رقمي بخبرة تزيد عن عقد في بناء تطبيقات ويب حائزة على جوائز للشركات الناشئة والوكالات وشركات Fortune 500. أجمع بين التميز التقني والتصميم الموجّه للتحويل.',
      'about.bio2': 'من الفكرة إلى الإطلاق، أقدم حلولاً قابلة للتوسع لا تبدو مذهلة فحسب بل تؤدي بشكل استثنائي — محسّنة للسرعة وSEO وتفاعل المستخدم.',
      'about.highlight1': 'أكثر من 150 مشروعاً ناجحاً عالمياً',
      'about.highlight2': 'خبير في React وNode.js والبنية السحابية',
      'about.highlight3': 'مصمم UI/UX معتمد بخبرة تسويقية',
      'about.highlight4': 'منهجية Agile مع تواصل شفاف',
      'about.cta': 'لنعمل معاً',
      'about.yearsExp': 'سنوات الخبرة',
      'stats.projects': 'مشروع مكتمل',
      'stats.clients': 'عميل سعيد',
      'stats.awards': 'جائزة',
      'stats.coffee': 'كوب قهوة',
      'services.badge': 'الخدمات',
      'services.title': 'حلول تحقق النتائج',
      'services.subtitle': 'خدمات رقمية متكاملة مصممة لرفع علامتك التجارية وتعظيم العائد على الاستثمار.',
      'services.web.title': 'تطوير الويب',
      'services.web.desc': 'تطبيقات ويب سريعة وقابلة للتوسع بأحدث الأطر. من صفحات الهبوط إلى منصات SaaS المعقدة.',
      'services.web.f1': 'تطبيقات React وNext.js',
      'services.web.f2': 'واجهات RESTful وGraphQL',
      'services.web.f3': 'تحسين الأداء',
      'services.design.title': 'تصميم UI/UX',
      'services.design.desc': 'واجهات مذهلة تحوّل الزوار إلى عملاء. بحث المستخدم، النماذج الأولية، وتصميم pixel-perfect.',
      'services.design.f1': 'بحث واختبار المستخدم',
      'services.design.f2': 'Wireframes ونماذج أولية',
      'services.design.f3': 'أنظمة التصميم',
      'services.seo.title': 'SEO والتسويق',
      'services.seo.desc': 'سيطر على نتائج البحث ونمّ جمهورك. SEO تقني، استراتيجية محتوى، وحملات مبنية على التحليلات.',
      'services.seo.f1': 'تدقيق SEO تقني',
      'services.seo.f2': 'استراتيجية المحتوى',
      'services.seo.f3': 'التحليلات والتقارير',
      'services.mobile.title': 'تطوير الموبايل',
      'services.mobile.desc': 'تطبيقات متعددة المنصات بأداء native. React Native وتطبيقات الويب التقدمية.',
      'services.mobile.f1': 'تطبيقات React Native',
      'services.mobile.f2': 'تطبيقات الويب التقدمية',
      'services.mobile.f3': 'تحسين متاجر التطبيقات',
      'services.cloud.title': 'السحابة وDevOps',
      'services.cloud.desc': 'بنية تحتية موثوقة تتوسع مع الطلب. AWS وDocker وخطوط CI/CD والمراقبة.',
      'services.cloud.f1': 'نشر AWS وAzure',
      'services.cloud.f2': 'Docker وKubernetes',
      'services.cloud.f3': 'أتمتة CI/CD',
      'services.consulting.title': 'استشارات تقنية',
      'services.consulting.desc': 'إرشاد استراتيجي لخارطة طريقك الرقمية. مراجعات البنية، التدريب، واختيار التقنيات.',
      'services.consulting.f1': 'مراجعات البنية',
      'services.consulting.f2': 'تدريب الفريق',
      'services.consulting.f3': 'تخطيط Tech Stack',
      'services.learnMore': 'اعرف المزيد',
      'skills.badge': 'المهارات',
      'skills.title': 'خبرة تقنية وإبداعية',
      'skills.subtitle': 'مجموعة مهارات متنوعة صقلتها سنوات من الخبرة العملية.',
      'skills.technical': 'المهارات التقنية',
      'skills.soft': 'المهارات الشخصية',
      'skills.communication': 'التواصل',
      'skills.problem': 'حل المشكلات',
      'skills.leadership': 'القيادة',
      'skills.creativity': 'الإبداع',
      'skills.time': 'إدارة الوقت',
      'skills.adaptability': 'القدرة على التكيف',
      'portfolio.badge': 'الأعمال',
      'portfolio.title': 'مشاريع مميزة',
      'portfolio.subtitle': 'مجموعة منتقاة من أفضل أعمالي عبر الصناعات والتقنيات.',
      'portfolio.seeMore': 'عرض المزيد من المشاريع',
      'portfolio.filter.all': 'الكل',
      'portfolio.filter.web': 'تطبيق ويب',
      'portfolio.filter.design': 'تصميم',
      'portfolio.filter.mobile': 'موبايل',
      'portfolio.p1.desc': 'لوحة تحليلات مالية فورية مع رؤى مدعومة بالذكاء الاصطناعي للعملاء المؤسسيين.',
      'portfolio.p2.desc': 'منصة تجارة إلكترونية فاخرة مع عرض منتجات ثلاثي الأبعاد وعملية دفع سلسة.',
      'portfolio.p3.desc': 'تطبيق صحي متعدد المنصات مع تكامل الأجهزة القابلة للارتداء وخطط صحية مخصصة.',
      'portfolio.p4.desc': 'منصة SaaS تعاونية للمؤسسات مع تحرير فوري وصلاحيات متقدمة.',
      'portfolio.p5.desc': 'منصة معرض إبداعي للفنانين مع إدارة المعارض وحجز العمولات.',
      'portfolio.p6.desc': 'تطبيق توصيل طعام عند الطلب مع تتبع فوري وتوصيات AI ومكافآت ولاء.',
      'testimonials.badge': 'آراء العملاء',
      'testimonials.title': 'ماذا يقول العملاء',
      'testimonials.subtitle': 'موثوق من قادة الصناعة حول العالم. إليك ما يقولونه.',
      'testimonials.t1.text': '"حوّل Alex منصتنا القديمة إلى منتج SaaS حديث عالي التحويل. زادت الإيرادات 340% خلال ستة أشهر. اهتمامه بالتفاصيل وتفكيره الاستراتيجي لا مثيل له."',
      'testimonials.t1.role': 'الرئيس التنفيذي، TechVentures Inc.',
      'testimonials.t2.text': '"العمل مع Alex غيّر قواعد اللعبة لشركتنا الناشئة. سلّم MVP pixel-perfect في وقت قياسي، وخبرته في SEO ساعدتنا على الترتيب #1 لكلماتنا المفتاحية خلال 3 أشهر."',
      'testimonials.t2.role': 'المؤسس، GrowthLab',
      'testimonials.t3.text': '"أكثر مستقل محترف عملت معه. تواصل Alex استثنائي، المواعيد النهائية تُلتزم دائماً، وجودة العمل تتجاوز التوقعات باستمرار. أنصح به بشدة!"',
      'testimonials.t3.role': 'مديرة التسويق، BrandForge',
      'experience.badge': 'الخبرات',
      'experience.title': 'رحلتي',
      'experience.subtitle': 'خط زمني لنموي المهني وخلفيتي التعليمية.',
      'experience.e1.title': 'مطور Full-Stack أول',
      'experience.e1.desc': 'قيادة مشاريع ويب معقدة لعملاء عالميين. التخصص في منصات SaaS والتجارة الإلكترونية والتحول الرقمي.',
      'experience.e2.title': 'مطور Frontend رئيسي',
      'experience.e2.desc': 'قيادة فريق من 8 مطورين لبناء تطبيقات React للمؤسسات. تنفيذ design systems وتحسين الأداء 60%.',
      'experience.e3.title': 'مطور Full-Stack',
      'experience.e3.desc': 'تطوير أكثر من 40 موقعاً وتطبيقاً. إدخال أطر JavaScript الحديثة وسير عمل Agile.',
      'experience.e4.title': 'مطور ويب مبتدئ',
      'experience.e4.desc': 'بناء مواقع responsive وتعلم ممارسات التطوير الحديثة. المساهمة في أكثر من 15 MVP.',
      'experience.edu.title': 'بكالوريوس علوم الحاسوب',
      'experience.edu.school': 'جامعة ستanford',
      'experience.edu.desc': 'تخرجت بامتياز. التركيز على هندسة البرمجيات وتفاعل الإنسان والحاسوب وريادة الأعمال.',
      'pricing.badge': 'الأسعار',
      'pricing.title': 'خطط أسعار شفافة',
      'pricing.subtitle': 'اختر الخطة المثالية لمشروعك. بدون رسوم مخفية، رضا مضمون.',
      'pricing.starter.title': 'المبتدئ',
      'pricing.starter.desc': 'مثالي للمشاريع الصغيرة وصفحات الهبوط',
      'pricing.starter.f1': 'موقع صفحة واحدة',
      'pricing.starter.f2': 'تصميم responsive',
      'pricing.starter.f3': 'إعداد SEO أساسي',
      'pricing.starter.f4': 'مراجعتان',
      'pricing.starter.f5': 'تسليم خلال 7 أيام',
      'pricing.starter.f6': 'تكامل CMS',
      'pricing.pro.title': 'المحترف',
      'pricing.pro.desc': 'مثالي للشركات النامية والناشئة',
      'pricing.pro.f1': 'موقع متعدد الصفحات (حتى 10)',
      'pricing.pro.f2': 'تصميم UI/UX مخصص',
      'pricing.pro.f3': 'SEO وتحليلات متقدمة',
      'pricing.pro.f4': 'تكامل CMS',
      'pricing.pro.f5': '5 مراجعات',
      'pricing.pro.f6': 'تسليم خلال 14 يوماً',
      'pricing.enterprise.title': 'المؤسسات',
      'pricing.enterprise.desc': 'حلول كاملة للمتطلبات المعقدة',
      'pricing.enterprise.f1': 'تطبيق ويب كامل',
      'pricing.enterprise.f2': 'Backend وAPI مخصص',
      'pricing.enterprise.f3': 'نشر سحابي',
      'pricing.enterprise.f4': 'مراجعات غير محدودة',
      'pricing.enterprise.f5': 'دعم 30 يوماً',
      'pricing.enterprise.f6': 'تسليم أولوية',
      'pricing.popular': 'الأكثر شعبية',
      'pricing.perProject': '/ مشروع',
      'pricing.getStarted': 'ابدأ الآن',
      'blog.badge': 'المدونة',
      'blog.title': 'أحدث المقالات',
      'blog.subtitle': 'أفكار حول التطوير والتصميم واستراتيجيات التسويق الرقمي.',
      'blog.cat.dev': 'تطوير',
      'blog.cat.design': 'تصميم',
      'blog.cat.seo': 'SEO',
      'blog.a1.title': '10 نصائح لأداء الويب في 2026',
      'blog.a1.desc': 'اكتشف تقنيات مت cutting-edge لتحقيق Core Web Vitals مثالية وتجارب مستخدم فائقة السرعة.',
      'blog.a2.title': 'اتجاهات UI التي تشكل SaaS في 2026',
      'blog.a2.desc': 'من glassmorphism إلى واجهات AI — استكشف أنماط التصميم التي ترفع معدلات التحويل.',
      'blog.a3.title': 'استراتيجيات SEO التي يحتاجها كل مستقل',
      'blog.a3.desc': 'تعلم كيف تحسّن portfolio وتجذب عملاء high-value وتسيطر على نتائج البحث.',
      'blog.readMore': 'اقرأ المزيد',
      'contact.badge': 'تواصل',
      'contact.title': 'لنبني شيئاً رائعاً',
      'contact.subtitle': 'مستعد لبدء مشروعك؟ تواصل معي لنناقش كيف يمكنني مساعدتك على النجاح.',
      'contact.email': 'البريد الإلكتروني',
      'contact.phone': 'الهاتف',
      'contact.location': 'الموقع',
      'contact.follow': 'تابعني',
      'contact.form.name': 'الاسم الكامل',
      'contact.form.namePlaceholder': 'أحمد محمد',
      'contact.form.email': 'البريد الإلكتروني',
      'contact.form.emailPlaceholder': 'ahmad@example.com',
      'contact.form.phone': 'رقم الهاتف',
      'contact.form.phonePlaceholder': '+966 50 000 0000',
      'contact.form.subject': 'الموضوع',
      'contact.form.subjectDefault': 'اختر موضوعاً',
      'contact.form.subjectWeb': 'تطوير الويب',
      'contact.form.subjectDesign': 'تصميم UI/UX',
      'contact.form.subjectSeo': 'SEO والتسويق',
      'contact.form.subjectConsulting': 'استشارات',
      'contact.form.subjectOther': 'أخرى',
      'contact.form.message': 'رسالتك',
      'contact.form.messagePlaceholder': 'أخبرني عن مشروعك...',
      'contact.form.submit': 'إرسال الرسالة',
      'contact.form.success': 'شكراً! تم إرسال رسالتك بنجاح. سأرد عليك خلال 24 ساعة.',
      'contact.form.error': 'يرجى ملء جميع الحقول المطلوبة بشكل صحيح.',
      'footer.desc': 'صناعة تجارب رقمية متميزة تحوّل الأعمال وتسعد المستخدمين حول العالم.',
      'footer.newsletter.label': 'البريد للنشرة',
      'footer.newsletter.placeholder': 'your@email.com',
      'footer.newsletter.success': 'تم الاشتراك في النشرة بنجاح!',
      'footer.quickLinks': 'روابط سريعة',
      'footer.services': 'الخدمات',
      'footer.contactInfo': 'معلومات التواصل',
      'footer.rights': 'جميع الحقوق محفوظة.',
      'footer.privacy': 'سياسة الخصوصية',
      'footer.terms': 'شروط الخدمة'
    }, detailI18n.ar)
  };

  /* Fix Arabic hero description - I had a typo mixing English */
  translations.ar['hero.description'] = 'أصمم تجارب رقمية متميزة تزيد التحويلات وتسعد المستخدمين وتنمو مع عملك. لنبني شيئاً استثنائياً معاً.';
  translations.ar['experience.edu.school'] = 'جامعة Stanford';
  translations.ar['blog.a1.desc'] = 'اكتشف أحدث التقنيات لتحسين Core Web Vitals وتقديم تجارب مستخدم فائقة السرعة.';
  translations.ar['blog.a3.desc'] = 'تعلم كيف تحسّن معرض أعمالك وتجذب عملاء ذوي قيمة عالية وتتصدر نتائج البحث.';

  /* ==========================================================================
     STATE
     ========================================================================== */
  let currentLang = window.APP_LOCALE || localStorage.getItem('portfolio-lang') || 'en';
  let typingIndex = 0;
  let charIndex = 0;
  let isDeleting = false;
  let typingTimeout = null;
  let testimonialIndex = 0;
  let testimonialAutoplay = null;
  let portfolioIndex = 0;
  let portfolioAutoplay = null;

  const bootstrapCss = document.getElementById('bootstrap-css');
  const BOOTSTRAP_LTR = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
  const BOOTSTRAP_RTL = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css';

  /* ==========================================================================
     i18n SYSTEM
     ========================================================================== */
  function setLanguage(lang) {
    if (!translations[lang]) return;

    if (window.APP_LOCALE) {
      const localePattern = /^\/(en|ar)(?=\/|$)/;
      const path = window.location.pathname.replace(localePattern, '') || '/';
      const target = `/${lang}${path === '/' ? '' : path}${window.location.search}${window.location.hash}`;

      if (lang !== window.APP_LOCALE) {
        localStorage.setItem('portfolio-lang', lang);
        window.location.href = target;
        return;
      }
    }

    currentLang = lang;
    localStorage.setItem('portfolio-lang', lang);

    const isRTL = lang === 'ar';
    document.documentElement.lang = lang;
    document.documentElement.dir = isRTL ? 'rtl' : 'ltr';
    document.body.dir = isRTL ? 'rtl' : 'ltr';

    if (bootstrapCss) {
      bootstrapCss.href = isRTL ? BOOTSTRAP_RTL : BOOTSTRAP_LTR;
    }

    document.querySelectorAll('[data-i18n]').forEach((el) => {
      const key = el.getAttribute('data-i18n');
      const text = translations[lang][key];
      if (text !== undefined) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') return;
        if (el.tagName === 'OPTION') {
          el.textContent = text;
        } else if (el.querySelector('i') && el.classList.contains('btn')) {
          const icon = el.querySelector('i');
          el.innerHTML = '';
          el.appendChild(icon.cloneNode(true));
          el.append(' ' + text);
        } else {
          el.textContent = text;
        }
      }
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
      const key = el.getAttribute('data-i18n-placeholder');
      const text = translations[lang][key];
      if (text !== undefined) el.placeholder = text;
    });

    document.querySelectorAll('.lang-btn').forEach((btn) => {
      const active = btn.dataset.lang === lang;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-pressed', active);
    });

    if (window.APP_PAGE_TITLES && window.APP_PAGE_TITLES[lang]) {
      document.title = window.APP_PAGE_TITLES[lang];
    }

    resetTypingEffect();
    refreshAOS();
  }

  function initLanguageSwitcher() {
    document.querySelectorAll('.lang-btn').forEach((btn) => {
      btn.addEventListener('click', () => setLanguage(btn.dataset.lang));
    });
    if (window.APP_LOCALE) {
      currentLang = window.APP_LOCALE;
      localStorage.setItem('portfolio-lang', window.APP_LOCALE);
    }
    setLanguage(currentLang);
  }

  /* ==========================================================================
     LOADING SCREEN — Ramadona Tech Animation
     ========================================================================== */
  const loaderSteps = [
    { progress: 15, status: 'loader.status' },
    { progress: 35, status: 'loader.status' },
    { progress: 55, status: 'loader.status2' },
    { progress: 75, status: 'loader.status3' },
    { progress: 100, status: 'loader.status4' }
  ];

  function initLoader() {
    const loader = document.getElementById('loader');

    if (document.body.classList.contains('no-loader') || !loader) {
      document.body.style.overflow = '';
      return;
    }

    const brand = document.getElementById('loaderBrand');
    const chars = brand ? brand.querySelectorAll('.loader-char') : [];
    const progressBar = document.getElementById('loaderProgressBar');
    const statusEl = document.getElementById('loaderStatus');

    function hideLoader() {
      loader.classList.add('hidden');
      document.body.style.overflow = '';
    }

    function updateStatus(key) {
      if (statusEl && translations[currentLang][key]) {
        statusEl.textContent = translations[currentLang][key];
        statusEl.setAttribute('data-i18n', key);
      }
    }

    function updateProgress(percent) {
      if (progressBar) progressBar.style.width = percent + '%';
    }

    if (!chars.length) {
      document.body.style.overflow = 'hidden';
      updateProgress(20);

      window.addEventListener('load', () => {
        updateProgress(100);
        setTimeout(hideLoader, 700);
      }, { once: true });

      setTimeout(() => {
        updateProgress(100);
        setTimeout(hideLoader, 600);
      }, 3200);

      return;
    }

    document.body.style.overflow = 'hidden';

    let charIndex = 0;
    let isComplete = false;

    function getStepForChar(index) {
      const ratio = (index + 1) / chars.length;
      const step = loaderSteps.find((s) => s.progress >= ratio * 100);
      return step || loaderSteps[loaderSteps.length - 1];
    }

    function revealNextChar() {
      if (charIndex >= chars.length) {
        finishLoader();
        return;
      }

      const char = chars[charIndex];
      char.classList.add('revealed');
      char.style.animationDelay = '0s';

      const step = getStepForChar(charIndex);
      updateProgress(step.progress);
      updateStatus(step.status);

      charIndex++;
      setTimeout(revealNextChar, 180);
    }

    function finishLoader() {
      if (isComplete) return;
      isComplete = true;
      brand?.classList.add('complete');
      updateProgress(100);
      updateStatus('loader.status4');
    }

    chars.forEach((char, i) => {
      char.style.animationDelay = (i * 0.05) + 's';
    });

    revealNextChar();

    window.addEventListener('load', () => {
      finishLoader();
      setTimeout(hideLoader, 700);
    });

    setTimeout(() => {
      finishLoader();
      setTimeout(hideLoader, 600);
    }, 3200);
  }

  /* ==========================================================================
     SCROLL PROGRESS BAR
     ========================================================================== */
  function initScrollProgress() {
    const progressBar = document.getElementById('scroll-progress');
    if (!progressBar) return;

    window.addEventListener('scroll', () => {
      const scrollTop = window.scrollY;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      progressBar.style.width = progress + '%';
      progressBar.setAttribute('aria-valuenow', Math.round(progress));
    }, { passive: true });
  }

  /* ==========================================================================
     STICKY NAVBAR
     ========================================================================== */
  function initNavbar() {
    const navbar = document.getElementById('navbar');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const sections = document.querySelectorAll('section[id]');

    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }, { passive: true });

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const id = entry.target.getAttribute('id');
            navLinks.forEach((link) => {
              link.classList.toggle('active', link.getAttribute('href') === '#' + id);
            });
          }
        });
      },
      { rootMargin: '-40% 0px -55% 0px' }
    );

    sections.forEach((section) => observer.observe(section));

    navLinks.forEach((link) => {
      link.addEventListener('click', () => {
        if (typeof window.closeMobileSideNav === 'function') {
          window.closeMobileSideNav();
        }
      });
    });
  }

  /* ==========================================================================
     MOBILE SIDE DRAWER NAVIGATION
     ========================================================================== */
  function initMobileSideNav() {
    const sideNav = document.getElementById('navbarNav');
    const overlay = document.getElementById('mobileNavOverlay');
    const closeBtn = document.getElementById('mobileSideNavClose');
    const menuBtn = document.getElementById('mobileMenuBtn');

    if (!sideNav || !overlay) return;

    const isSideNavViewport = () => window.matchMedia('(max-width: 991.98px)').matches;

    function openSideNav() {
      if (!isSideNavViewport()) return;
      sideNav.classList.add('show');
      overlay.classList.add('show');
      document.body.classList.add('side-nav-open');
      menuBtn?.setAttribute('aria-expanded', 'true');
      overlay.setAttribute('aria-hidden', 'false');
    }

    function closeSideNav() {
      sideNav.classList.remove('show');
      overlay.classList.remove('show');
      document.body.classList.remove('side-nav-open');
      menuBtn?.setAttribute('aria-expanded', 'false');
      overlay.setAttribute('aria-hidden', 'true');
    }

    window.openMobileSideNav = openSideNav;
    window.closeMobileSideNav = closeSideNav;

    closeBtn?.addEventListener('click', closeSideNav);
    overlay.addEventListener('click', closeSideNav);

    menuBtn?.addEventListener('click', (e) => {
      if (!isSideNavViewport()) return;
      e.preventDefault();
      openSideNav();
    });

    sideNav.querySelectorAll('.nav-link, .nav-cta').forEach((link) => {
      link.addEventListener('click', () => {
        if (isSideNavViewport()) closeSideNav();
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sideNav.classList.contains('show')) {
        closeSideNav();
      }
    });

    window.addEventListener('resize', () => {
      if (!isSideNavViewport()) closeSideNav();
    }, { passive: true });
  }

  /* ==========================================================================
     BACK TO TOP
     ========================================================================== */
  function initBackToTop() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
      btn.classList.toggle('visible', window.scrollY > 500);
    }, { passive: true });

    btn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ==========================================================================
     TYPING EFFECT
     ========================================================================== */
  function resetTypingEffect() {
    clearTimeout(typingTimeout);
    typingIndex = 0;
    charIndex = 0;
    isDeleting = false;
    const el = document.getElementById('typing-text');
    if (el) el.textContent = '';
    typeEffect();
  }

  function getTypingPhrases() {
    if (window.HERO_TYPING_PHRASES) {
      const phrases = window.HERO_TYPING_PHRASES[currentLang];
      if (Array.isArray(phrases) && phrases.length) {
        return phrases;
      }
    }

    return translations[currentLang]['hero.typing'] || [];
  }

  function typeEffect() {
    const el = document.getElementById('typing-text');
    if (!el) return;

    const phrases = getTypingPhrases();
    if (!phrases.length) return;

    const currentPhrase = phrases[typingIndex % phrases.length];
    const speed = isDeleting ? 40 : 80;

    if (!isDeleting) {
      el.textContent = currentPhrase.substring(0, charIndex + 1);
      charIndex++;
      if (charIndex === currentPhrase.length) {
        isDeleting = true;
        typingTimeout = setTimeout(typeEffect, 2000);
        return;
      }
    } else {
      el.textContent = currentPhrase.substring(0, charIndex - 1);
      charIndex--;
      if (charIndex === 0) {
        isDeleting = false;
        typingIndex++;
      }
    }

    typingTimeout = setTimeout(typeEffect, speed);
  }

  /* ==========================================================================
     PARTICLE BACKGROUND
     ========================================================================== */
  function initParticles() {
    const canvas = document.getElementById('particles-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let particles = [];
    let animationId = null;
    let width = 0;
    let height = 0;

    function resize() {
      width = canvas.width = canvas.offsetWidth;
      height = canvas.height = canvas.offsetHeight;
    }

    function createParticles() {
      const count = Math.min(Math.floor(width * height / 12000), 80);
      particles = [];
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - 0.5) * 0.5,
          vy: (Math.random() - 0.5) * 0.5,
          radius: Math.random() * 2 + 1,
          opacity: Math.random() * 0.5 + 0.2
        });
      }
    }

    function draw() {
      ctx.clearRect(0, 0, width, height);

      particles.forEach((p, i) => {
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(102, 126, 234, ${p.opacity})`;
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const p2 = particles[j];
          const dx = p.x - p2.x;
          const dy = p.y - p2.y;
          const dist = Math.sqrt(dx * dx + dy * dy);

          if (dist < 120) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = `rgba(102, 126, 234, ${0.08 * (1 - dist / 120)})`;
            ctx.stroke();
          }
        }
      });

      animationId = requestAnimationFrame(draw);
    }

    function start() {
      resize();
      createParticles();
      draw();
    }

    window.addEventListener('resize', () => {
      cancelAnimationFrame(animationId);
      start();
    });

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    start();
  }

  /* ==========================================================================
     COUNTER ANIMATION
     ========================================================================== */
  function initCounters() {
    const counters = document.querySelectorAll('.stat-number');
    if (!counters.length) return;

    const animateCounter = (el) => {
      const target = parseInt(el.dataset.count, 10);
      const duration = 2000;
      const start = performance.now();

      const update = (now) => {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(target * eased).toLocaleString(currentLang === 'ar' ? 'ar-SA' : 'en-US');
        if (progress < 1) requestAnimationFrame(update);
      };

      requestAnimationFrame(update);
    };

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.5 }
    );

    counters.forEach((counter) => observer.observe(counter));
  }

  /* ==========================================================================
     SKILL BARS ANIMATION
     ========================================================================== */
  function initSkillBars() {
    const bars = document.querySelectorAll('.skill-progress');
    if (!bars.length) return;

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const bar = entry.target;
            const width = bar.dataset.width;
            setTimeout(() => {
              bar.style.width = width + '%';
              bar.classList.add('animated');
            }, 200);
            obs.unobserve(bar);
          }
        });
      },
      { threshold: 0.3 }
    );

    bars.forEach((bar) => observer.observe(bar));
  }

  /* ==========================================================================
     PORTFOLIO FILTER
     ========================================================================== */
  function initPortfolioFilter() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.portfolio-item');

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        filterBtns.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;

        items.forEach((item) => {
          const category = item.dataset.category;
          const show = filter === 'all' || category === filter;
          item.classList.toggle('hidden', !show);
          if (show) {
            item.style.animation = 'fadeIn 0.5s ease';
          }
        });
      });
    });
  }

  /* ==========================================================================
     PORTFOLIO SLIDER
     ========================================================================== */
  function initPortfolioSlider() {
    const slider = document.getElementById('portfolioSlider');
    const track = document.getElementById('portfolioTrack');
    const dotsContainer = document.getElementById('portfolioDots');
    const prevBtn = document.getElementById('portfolioPrev');
    const nextBtn = document.getElementById('portfolioNext');

    if (!slider || !track) return;

    const slides = track.querySelectorAll('.portfolio-slide');
    if (!slides.length) return;

    function getSlidesPerView() {
      if (window.innerWidth >= 992) return Math.min(3, slides.length);
      if (window.innerWidth >= 768) return Math.min(2, slides.length);
      return 1;
    }

    function getMaxIndex() {
      return Math.max(0, slides.length - getSlidesPerView());
    }

    function getOffset(index) {
      const slideWidth = slides[0].getBoundingClientRect().width;
      const gap = parseFloat(getComputedStyle(track).gap) || 24;
      const distance = index * (slideWidth + gap);
      return document.documentElement.dir === 'rtl' ? distance : -distance;
    }

    function renderDots() {
      if (!dotsContainer) return;

      dotsContainer.innerHTML = '';
      const pages = getMaxIndex() + 1;

      for (let i = 0; i < pages; i++) {
        const dot = document.createElement('button');
        dot.className = 'portfolio-dot' + (i === portfolioIndex ? ' active' : '');
        dot.setAttribute('aria-label', 'Portfolio slide ' + (i + 1));
        dot.setAttribute('role', 'tab');
        dot.addEventListener('click', () => {
          goToSlide(i);
          resetAutoplay();
        });
        dotsContainer.appendChild(dot);
      }
    }

    function updateControls() {
      prevBtn?.toggleAttribute('disabled', portfolioIndex === 0);
      nextBtn?.toggleAttribute('disabled', portfolioIndex >= getMaxIndex());

      dotsContainer?.querySelectorAll('.portfolio-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === portfolioIndex);
      });
    }

    function goToSlide(index) {
      portfolioIndex = Math.max(0, Math.min(index, getMaxIndex()));
      track.style.transform = 'translateX(' + getOffset(portfolioIndex) + 'px)';
      updateControls();
    }

    function nextSlide() {
      goToSlide(portfolioIndex >= getMaxIndex() ? 0 : portfolioIndex + 1);
    }

    function prevSlide() {
      goToSlide(portfolioIndex <= 0 ? getMaxIndex() : portfolioIndex - 1);
    }

    prevBtn?.addEventListener('click', () => {
      prevSlide();
      resetAutoplay();
    });

    nextBtn?.addEventListener('click', () => {
      nextSlide();
      resetAutoplay();
    });

    function resetAutoplay() {
      clearInterval(portfolioAutoplay);
      if (slides.length <= getSlidesPerView()) return;
      portfolioAutoplay = setInterval(nextSlide, 7000);
    }

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        renderDots();
        goToSlide(Math.min(portfolioIndex, getMaxIndex()));
      }, 150);
    });

    let touchStartX = 0;
    slider.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    slider.addEventListener('touchend', (e) => {
      const diff = touchStartX - e.changedTouches[0].screenX;
      if (Math.abs(diff) <= 50) return;
      diff > 0 ? nextSlide() : prevSlide();
      resetAutoplay();
    }, { passive: true });

    renderDots();
    goToSlide(0);
    resetAutoplay();
  }

  /* ==========================================================================
     TESTIMONIAL SLIDER
     ========================================================================== */
  function initTestimonialSlider() {
    const slides = document.querySelectorAll('.testimonial-slide');
    const dotsContainer = document.getElementById('testimonialDots');
    const prevBtn = document.getElementById('testimonialPrev');
    const nextBtn = document.getElementById('testimonialNext');

    if (!slides.length || !dotsContainer) return;

    slides.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.className = 'testimonial-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Testimonial ' + (i + 1));
      dot.setAttribute('role', 'tab');
      dot.addEventListener('click', () => goToSlide(i));
      dotsContainer.appendChild(dot);
    });

    const dots = dotsContainer.querySelectorAll('.testimonial-dot');

    function goToSlide(index) {
      testimonialIndex = index;
      slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
      dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
    }

    function nextSlide() {
      goToSlide((testimonialIndex + 1) % slides.length);
    }

    function prevSlide() {
      goToSlide((testimonialIndex - 1 + slides.length) % slides.length);
    }

    prevBtn?.addEventListener('click', () => {
      prevSlide();
      resetAutoplay();
    });

    nextBtn?.addEventListener('click', () => {
      nextSlide();
      resetAutoplay();
    });

    function resetAutoplay() {
      clearInterval(testimonialAutoplay);
      testimonialAutoplay = setInterval(nextSlide, 6000);
    }

    resetAutoplay();

    const slider = document.getElementById('testimonialSlider');
    let touchStartX = 0;

    slider?.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    slider?.addEventListener('touchend', (e) => {
      const diff = touchStartX - e.changedTouches[0].screenX;
      if (Math.abs(diff) > 50) {
        diff > 0 ? nextSlide() : prevSlide();
        resetAutoplay();
      }
    }, { passive: true });
  }

  /* ==========================================================================
     CONTACT FORM
     ========================================================================== */
  function initContactForm() {
    const form = document.getElementById('contactForm');
    const feedback = document.getElementById('formFeedback');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const name = form.querySelector('#contactName').value.trim();
      const email = form.querySelector('#contactEmail').value.trim();
      const message = form.querySelector('#contactMessage').value.trim();
      const subject = form.querySelector('#contactSubject').value;

      const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      if (!name || !emailValid || !subject || !message) {
        showFeedback(feedback, translations[currentLang]['contact.form.error'], 'error');
        return;
      }

      const submitBtn = form.querySelector('[type="submit"]');
      submitBtn.disabled = true;

      const payload = {
        name,
        email,
        phone: form.querySelector('#contactPhone')?.value?.trim() || null,
        subject,
        message,
      };

      const contactUrl = window.APP_ROUTES?.contact || '/contact';
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

      fetch(contactUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken || '',
        },
        body: JSON.stringify(payload),
      })
        .then(async (response) => {
          const data = await response.json().catch(() => ({}));

          if (!response.ok) {
            throw new Error(data.message || translations[currentLang]['contact.form.error']);
          }

          showFeedback(feedback, data.message || translations[currentLang]['contact.form.success'], 'success');
          form.reset();
        })
        .catch(() => {
          showFeedback(feedback, translations[currentLang]['contact.form.error'], 'error');
        })
        .finally(() => {
          submitBtn.disabled = false;
        });
    });
  }

  /* ==========================================================================
     NEWSLETTER FORM
     ========================================================================== */
  function initNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    const feedback = document.getElementById('newsletterFeedback');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = form.querySelector('#newsletterEmail').value.trim();
      const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      if (!emailValid) {
        showFeedback(feedback, translations[currentLang]['contact.form.error'], 'error');
        return;
      }

      const newsletterUrl = window.APP_ROUTES?.newsletter || '/newsletter';
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

      fetch(newsletterUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken || '',
        },
        body: JSON.stringify({ email }),
      })
        .then(async (response) => {
          const data = await response.json().catch(() => ({}));

          if (!response.ok) {
            throw new Error(data.message || translations[currentLang]['contact.form.error']);
          }

          showFeedback(feedback, data.message || translations[currentLang]['footer.newsletter.success'], 'success');
          form.reset();
        })
        .catch(() => {
          showFeedback(feedback, translations[currentLang]['contact.form.error'], 'error');
        });
    });
  }

  function showFeedback(el, message, type) {
    if (!el) return;
    el.textContent = message;
    el.className = 'form-feedback show ' + type;
    setTimeout(() => el.classList.remove('show'), 5000);
  }

  /* ==========================================================================
     SMOOTH SCROLL FOR ANCHOR LINKS
     ========================================================================== */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener('click', (e) => {
        const targetId = anchor.getAttribute('href');
        if (targetId === '#') return;

        const target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });
  }

  /* ==========================================================================
     AOS INITIALIZATION
     ========================================================================== */
  function initAOS() {
    if (typeof AOS !== 'undefined') {
      AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 80,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'phone' : false
      });
    }
  }

  function refreshAOS() {
    if (typeof AOS !== 'undefined') {
      AOS.refreshHard();
    }
  }

  /* ==========================================================================
     MICRO INTERACTIONS — Magnetic buttons
     ========================================================================== */
  function initMicroInteractions() {
    document.querySelectorAll('.btn-glow, .service-card, .portfolio-card').forEach((el) => {
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        el.style.setProperty('--mouse-x', x + 'px');
        el.style.setProperty('--mouse-y', y + 'px');
      });
    });
  }

  /* ==========================================================================
     MOBILE BOTTOM NAVIGATION
     ========================================================================== */
  function initMobileBottomNav() {
    const bottomNav = document.getElementById('mobileBottomNav');
    const menuBtn = document.getElementById('mobileMenuBtn');
    const navItems = document.querySelectorAll('.mobile-nav-item[data-section]');
    const sections = document.querySelectorAll('section[id]');

    if (!bottomNav) return;

    if (window.matchMedia('(min-width: 768px)').matches) {
      document.body.classList.remove('has-mobile-nav');
      return;
    }

    document.body.classList.add('has-mobile-nav');

    navItems.forEach((item) => {
      item.addEventListener('click', () => {
        if (typeof window.closeMobileSideNav === 'function') {
          window.closeMobileSideNav();
        }
        menuBtn?.setAttribute('aria-expanded', 'false');
      });
    });

    if (sections.length && navItems.length) {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const id = entry.target.getAttribute('id');
              navItems.forEach((item) => {
                item.classList.toggle('active', item.dataset.section === id);
              });
            }
          });
        },
        { rootMargin: '-45% 0px -50% 0px', threshold: 0 }
      );
      sections.forEach((section) => observer.observe(section));
    }

    window.addEventListener('resize', () => {
      if (window.matchMedia('(min-width: 768px)').matches) {
        document.body.classList.remove('has-mobile-nav');
      } else {
        document.body.classList.add('has-mobile-nav');
      }
    }, { passive: true });
  }

  /* ==========================================================================
     INIT — DOM Ready
     ========================================================================== */
  document.addEventListener('DOMContentLoaded', () => {
    const isDetailPage = document.body.classList.contains('detail-page');

    initLoader();
    initLanguageSwitcher();
    initScrollProgress();
    initNavbar();
    initMobileSideNav();
    initBackToTop();
    initMobileBottomNav();
    initSmoothScroll();
    initAOS();
    initNewsletterForm();

    if (!isDetailPage) {
      initParticles();
      initCounters();
      initSkillBars();
      initPortfolioSlider();
      initTestimonialSlider();
      initContactForm();
      initMicroInteractions();
    }
  });

})();
