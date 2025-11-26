import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import FAQAccordion from "@/components/faq-accordion"

export default function FAQPage() {
  const faqs = [
    {
      question: "ما هي منصّة العنقاء للرحلات المحمدية؟",
      answer:
        "منصّة العنقاء للرحلات المحمدية هي مشروع من مؤسسة العنقاء، متخصصة في تنظيم العمرة المحمدية لإحياء سنن الرسول ﷺ، وربط من يرغب بأدائها بالمتبرّعين والداعمين.",
    },
    {
      question: "ما المقصود بالعمرة المحمدية؟",
      answer:
        "العمرة المحمدية هي رحلة عمرة تُبنى على إحياء السنن النبوية في السفر والعبادة، من آداب الخروج والدعاء وأذكار الطريق، وطريقة أداء المناسك كما ورد عن النبي ﷺ.",
    },
    {
      question: "هل يوجد دفع إلكتروني عبر الموقع؟",
      answer:
        "لا حاليًا. هذه المرحلة الأولى من الإطلاق، والتبرعات والحالات يتم التواصل فيها مباشرة من فريق مؤسسة العنقاء بطرق آمنة.",
    },
    {
      question: "هل أنا ملزم بشيء بمجرد تعبئة النموذج؟",
      answer: "لا، التسجيل مبدئي فقط. الفريق سيتواصل معك لشرح التفاصيل والخطوات قبل أي التزام.",
    },
    {
      question: "كيف أتأكد أن من يتواصل معي فعلًا من الفريق؟",
      answer: "تحقق من الأرقام والقنوات الرسمية في صفحة تواصل معنا. لا تشارك معلومات شخصية مع أي جهة غير موثوقة.",
    },
  ]

  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-20 px-4 md:px-6">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl md:text-5xl font-bold text-primary mb-8 text-balance">الأسئلة الشائعة</h1>
          <FAQAccordion items={faqs} />
        </div>
      </div>
      <Footer />
    </main>
  )
}
