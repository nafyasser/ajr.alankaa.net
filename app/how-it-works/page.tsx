import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import Link from "next/link"
import { CheckCircle, Eye, Phone, Zap } from "lucide-react"

export default function HowItWorksPage() {
  const steps = [
    {
      icon: CheckCircle,
      title: "التسجيل الإلكتروني",
      description: "عبر ثلاثة نماذج: تسجيل عمرة – طلب دعم – تبرّع.",
    },
    {
      icon: Eye,
      title: "مراجعة وتحقّق",
      description: "فريق مؤسسة العنقاء يراجع البيانات، ويتأكد من جدّية الطلبات وأولوية الحالات.",
    },
    {
      icon: Phone,
      title: "التواصل المباشر",
      description: "نتواصل معك على رقمك المسجّل (هاتف/واتساب) لشرح الرحلات، التكاليف، وطريقة التبرّع.",
    },
    {
      icon: Zap,
      title: "تنفيذ العمرة المحمدية",
      description:
        "عند اكتمال الترتيبات، يتم تنظيم العمرة المحمدية مع حملات وجهات معتمدة، مع إطلاع المتبرّعين – قدر المستطاع – على الأثر بشكل محترم يحافظ على الخصوصية.",
    },
  ]

  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-20 px-4 md:px-6">
        <div className="max-w-7xl mx-auto">
          <h1 className="text-4xl md:text-5xl font-bold text-primary mb-6 text-balance">كيف نعمل؟</h1>
          <p className="text-lg text-muted-foreground mb-12 max-w-3xl">
            نعمل حاليًا وفق نموذج بسيط وواضح في مرحلة الإطلاق الأولى
          </p>

          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            {steps.map((step, index) => {
              const Icon = step.icon
              return (
                <div key={index} className="bg-card border border-border rounded-xl p-6">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mb-4 text-primary">
                    <Icon size={24} strokeWidth={1.5} />
                  </div>
                  <h3 className="text-lg font-bold mb-3 text-foreground">{step.title}</h3>
                  <p className="text-muted-foreground text-sm leading-relaxed">{step.description}</p>
                </div>
              )
            })}
          </div>

          <div className="text-center">
            <p className="text-foreground mb-6">هل أنت مستعد للبدء؟</p>
            <div className="flex flex-col md:flex-row gap-4 justify-center">
              <Link
                href="/register-umrah"
                className="inline-flex items-center justify-center px-6 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
              >
                أسجّل للعمرة
              </Link>
              <Link
                href="/request-support"
                className="inline-flex items-center justify-center px-6 py-3 border border-primary text-primary rounded-lg font-semibold hover:bg-primary/5 transition-colors"
              >
                أحتاج دعمًا
              </Link>
              <Link
                href="/donate"
                className="inline-flex items-center justify-center px-6 py-3 border border-accent text-accent rounded-lg font-semibold hover:bg-accent/5 transition-colors"
              >
                أريد التبرع
              </Link>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
