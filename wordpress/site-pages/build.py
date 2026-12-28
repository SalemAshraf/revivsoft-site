"""Builds the site pages (Arabic + English) into dist/ with a manifest for the publisher."""
import json, os, re, shutil
import ui, main_pages, services, articles, cases, markets, dishbay, guides
import importlib.util
spec = importlib.util.spec_from_file_location('product_build', os.path.join(ui.HERE, '..', 'product-pages', 'build.py'))
B = importlib.util.module_from_spec(spec); spec.loader.exec_module(B)

IDS = dict(services=(278, 234), products=(271, 227), work=(287, 243), branding=(288, 244), about=(250, 206), process=(270, 226), contact=(258, 214), faq=(264, 220), insights=(268, 224))
IDS.update({'web-design': (284, 240), 'custom-software': (259, 215), 'erp-systems': (262, 218), 'hr-system': (267, 223), 'real-estate-crm': (272, 228), 'dental-clinic-software': (260, 216), 'whatsapp-automation': (285, 241), 'ai-automation': (252, 208), 'seo-services': (277, 233), 'systems-integration': (280, 236), 'shopify': (624, 626), 'wordpress': (628, 630), 'ecommerce': (632, 634), 'mobile-apps': (666, 668)})
IDS.update({'sakn-desk-case': (275, 231), 'tibops-case': (282, 238), 'confirmship-case': (257, 213), 'saudi-arabia': (276, 232), 'egypt': (261, 217), 'alexandria': (253, 209), 'uae': (283, 239), 'kuwait': (269, 225)})
IDS.update({'real-estate-crm-checklist': (273, 229), 'excel-to-erp': (263, 219), 'shift-attendance': (279, 235), 'clinic-no-shows': (255, 211), 'whatsapp-cod-confirmation': (286, 242), 'arabic-seo-basics': (254, 210)})

# Drafts until the person approves them; the English ones have no page id yet.
IDS.update({'ecommerce-website-cost': (683, 683001), 'shopify-vs-woocommerce': (684, 684001)})

R = 'ريفيف سوليوشنز'
# slug: (Arabic page title, search title, search description) for pages whose old text was colloquial or left Dishbay out
META = {
 'products': [('المنتجات', 'منتجات ريفيف: ديش باي وسكن ديسك وطب أوبس وأفراد', 'ستة أنظمة جاهزة بنيناها: ديش باي للمطاعم، وسكن ديسك للعقارات، وطب أوبس للعيادات، وأفراد للموارد البشرية، وجيم ديسك للبلايستيشن، وكونفيرم شيب للمتاجر.'), ('Products', 'Products: Dishbay, Sakn Desk, TibOps, Afrad and more', 'Six ready systems from Reviv: Dishbay for restaurants, Sakn Desk for real estate, TibOps for clinics, Afrad for HR, GameDesk for cafés, ConfirmShip for stores.')],
 'work': [('أعمالنا', 'أعمال ريفيف: أنظمة ومواقع وهويات قبل وبعد', 'أنظمة تعمل اليوم للمطاعم والعقارات والعيادات والمتاجر، وهويات صممناها. كل مشروع بشكل العمل قبله وبعده.'), None],
 'branding': [('تصميم الهويات', 'تصميم هوية بصرية وشعارات | ريفيف', 'هويات بصرية صممناها لكارتنتا وجيم ديسك وكونفيرم شيب وVysoya: فكرة الشعار والألوان والخطوط وأماكن الاستخدام.'), None],
 'about': [('عن ريفيف', 'عن ريفيف سوليوشنز: شركة برمجيات في الإسكندرية', 'ريفيف سوليوشنز شركة برمجيات تبني المواقع والتطبيقات والأنظمة وأتمتة الذكاء الاصطناعي، وتشغّل ستة منتجات من بنائها، بالعربية والإنجليزية.'), ('About', 'About Reviv Solutions: a small software company', 'Reviv Solutions is a software company. Six products of our own, client systems built to order, AI automation, websites and hosting, in Arabic and English.')],
 'process': [('طريقة العمل', 'طريقة العمل في ريفيف: من أول مكالمة إلى الإطلاق', 'كيف نعمل في ريفيف سوليوشنز: نفهم ونصمم ونبني ونطلق، بنطاق مكتوب وسعر ثابت ودفعة كل أسبوعين ونسخة تجريبية قبل التشغيل.'), None],
 'contact': [('تواصل معنا', 'تواصل مع ريفيف سوليوشنز: واتساب وبريد ونموذج', 'تواصل مع ريفيف سوليوشنز على واتساب أو البريد أو من خلال النموذج، واحجز استشارة مجانية لمشروعك.'), None],
 'faq': [('الأسئلة الشائعة', 'الأسئلة الشائعة: السعر وملكية الكود والدعم | ريفيف', 'إجابات مباشرة عن سعر المشروع ومدته وملكية الكود والدعم بعد الإطلاق والاستضافة والعمل بالعربية والإنجليزية.'), None],
 'insights': [('المقالات', 'مقالات عن الأنظمة والمواقع والسيو العربي | ريفيف', 'مقالات عملية عن CRM العقارات وأنظمة ERP والموارد البشرية والعيادات وتأكيد الطلبات على واتساب والسيو العربي.'), None],
 'sakn-desk-case': [('دراسة حالة سكن ديسك', 'دراسة حالة سكن ديسك: من واتساب وإكسل إلى لوحة واحدة', 'كيف نقل مكتب عقاري عملاءه ووحداته وعقود الإيجار من واتساب وإكسل إلى لوحة واحدة. دراسة حالة من ريفيف سوليوشنز.'), None],
 'tibops-case': [('دراسة حالة طب أوبس', 'دراسة حالة طب أوبس: من الدفتر الورقي إلى نظام واحد', 'كيف استبدلت عيادة الدفتر الورقي وكروت الجلسات بنظام واحد للاستقبال والأطباء. دراسة حالة من ريفيف سوليوشنز.'), None],
 'confirmship-case': [('دراسة حالة كونفيرم شيب', 'دراسة حالة كونفيرم شيب: تأكيد الدفع عند الاستلام', 'كيف انتقل متجر من تأكيد طلبات الدفع عند الاستلام يدويًا إلى تأكيد تلقائي عبر واتساب. دراسة حالة من ريفيف سوليوشنز.'), None],
 'real-estate-crm-checklist': [('كيف تختار CRM عقاري؟', 'كيف تختار CRM عقاري؟ 8 نقاط قبل التعاقد', 'قائمة عملية لمكاتب العقارات قبل شراء نظام CRM: مصادر العملاء، وإتاحة الوحدات، والإيجارات، واللغة، ونقل البيانات.'), None],
 'excel-to-erp': [('متى لا تعود ملفات إكسل كافية؟', 'متى تنتقل من إكسل إلى نظام ERP؟ علامات واضحة', 'العلامات التي تقول إن شركتك كبرت على ملفات إكسل في المخزون والمبيعات والحسابات، وما يصلحه نظام ERP أولًا.'), None],
 'shift-attendance': [('الحضور والإجازات في فرق الورديات', 'الحضور والانصراف بالورديات: 3 قواعد قبل البرنامج', 'كيف يُحسب الحضور بالورديات والوقت الإضافي وأرصدة الإجازات، والقواعد التي تكتبها قبل شراء نظام موارد بشرية.'), None],
 'clinic-no-shows': [('تقليل الغياب في عيادة الأسنان', 'تقليل غياب المرضى في عيادة الأسنان: خطوات عملية', 'طرق عملية لتقليل غياب المرضى: توقيت التذكير، وعربون المواعيد الطويلة، وتسجيل الغياب، ومسؤول واحد عن القائمة.'), None],
 'whatsapp-cod-confirmation': [('تأكيد طلبات الدفع عند الاستلام على واتساب', 'تأكيد طلبات الدفع عند الاستلام على واتساب', 'كيف تؤكد طلبات الدفع عند الاستلام على واتساب: ماذا تكتب، ومتى ترسل، وماذا تفعل عند عدم الرد، وما الذي تقيسه.'), None],
 'arabic-seo-basics': [('لماذا لا تظهر صفحاتك العربية في البحث؟', 'لماذا لا تظهر صفحاتك العربية في جوجل؟ 5 إصلاحات', 'خمسة أسباب تمنع الصفحات العربية من الظهور في البحث: روابط اللغات، وhreflang، والترجمة الآلية، والبطء، والصفحات الضعيفة.'), None]}
DISH = [('ديش باي', 'ديش باي: منيو QR وطلبات للمطاعم والكافيهات | ريفيف', 'ديش باي منيو QR وإدارة طلبات للمطاعم والكافيهات: كود لكل ترابيزة، وطلبات على واتساب ولوحة التحكم، وكاشير وإحصائيات. جرّبه سبعة أيام مجانًا.'),
        ('Dishbay', 'Dishbay: QR menu and orders for restaurants | Reviv', 'Dishbay is a QR menu and order system for restaurants and cafés: a code per table, orders on WhatsApp and the dashboard, cashier and statistics. Seven days free.')]
META.update(guides.META)
SUFFIX = (f' | {R}', ' | Reviv Solutions')

def fix(h): return re.sub(r'assets/product/site-dishbay-(ar|en)\.webp', 'assets/pages/site-dishbay-ar.webp', h)

def render(slug):
    if slug == 'dishbay':
        h = B.page(lambda t: dishbay.dishbay(t), ui.L)
        return fix(h)
    for mod in (services, articles, cases, markets, guides):
        pool = getattr(mod, 'AR')
        if slug in pool: th, body = mod.page(slug); break
    else: th, body = main_pages.ALL[slug]()
    return fix(ui.pick(f'<div class="rvp rvs th-{th}">{body}</div>'))

if __name__ == '__main__':
    os.chdir(ui.HERE)
    shutil.rmtree('dist', ignore_errors=True); os.makedirs('dist/assets')
    pages = []
    for ui.L in (0, 1):
        for slug, ids in {**IDS, 'dishbay': None}.items():
            h = render(slug)
            m = DISH[ui.L] if slug == 'dishbay' else (META.get(slug) or (None, None))[ui.L]
            p = dict(id=ids[ui.L], file=f'{ids[ui.L]}.html') if ids else dict(slug='dishbay', parent=(0, 204)[ui.L], file=f'dishbay-{("ar", "en")[ui.L]}.html')
            if m: p.update(title=m[0] + SUFFIX[ui.L], meta=dict(rank_math_title=m[1], rank_math_description=m[2]))
            if m: assert len(m[1]) <= 62 and len(m[2]) <= 165, (slug, len(m[1]), len(m[2]))
            if slug in ('shopify', 'wordpress', 'ecommerce', 'mobile-apps', 'dishbay'): p.setdefault('meta', {})['rank_math_rich_snippet'] = 'off'  # the theme writes the structured data
            p['name'] = slug; p['lang'] = ('ar', 'en')[ui.L]
            open(f'dist/{p["file"]}', 'w').write(h); pages.append(p)
    for f in ('site.css', 'site.js'): shutil.copy(f, 'dist/assets/')
    shutil.copy('../product-pages/img/site-dishbay-ar.webp', 'dist/assets/')
    json.dump(dict(assets=sorted(os.listdir('dist/assets')), pages=pages), open('dist/manifest.json', 'w'), ensure_ascii=False, indent=1)
    print(len(pages), 'pages')
