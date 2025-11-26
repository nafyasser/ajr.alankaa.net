import { CheckCircle, Eye, Phone, Zap } from "lucide-react"

const steps = [
  {
    icon: CheckCircle,
    title: "تسجّل الطلب أو التبرّع",
    description: "تعبئة نموذج بسيط عبر الموقع.",
  },
  {
    icon: Eye,
    title: "نراجع المعلومات",
    description: "فريق مؤسسة العنقاء يراجع البيانات ويتأكد من الأولويات.",
  },
  {
    icon: Phone,
    title: "نتواصل معك شخصيًا",
    description: "عبر الهاتف أو واتساب لتوضيح كل التفاصيل قبل أي خطوة.",
  },
  {
    icon: Zap,
    title: "تنظيم العمرة المحمدية",
    description: "عند تيسّر الأسباب والتبرّعات، يتم تنظيم الرحلة مع جهات معتمدة.",
  },
]

export default function ProcessSection() {
  return (
    <section className="py-16 md:py-24 px-4 md:px-6">
      <div className="max-w-7xl mx-auto">
        <h2 className="text-3xl md:text-4xl font-bold text-center mb-12 text-balance">
          كيف تعمل منصّة العنقاء للرحلات المحمدية؟
        </h2>

        <div className="grid md:grid-cols-4 gap-6">
          {steps.map((step, index) => {
            const Icon = step.icon
            return (
              <div key={index} className="relative">
                <div className="bg-card border border-border rounded-xl p-6 text-center h-full">
                  <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4 text-primary">
                    <Icon size={24} strokeWidth={1.5} />
                  </div>
                  <h3 className="text-lg font-bold mb-3 text-foreground">{step.title}</h3>
                  <p className="text-muted-foreground text-sm leading-relaxed">{step.description}</p>
                </div>
                {index < steps.length - 1 && (
                  <div className="hidden md:block absolute -right-3 top-1/2 w-6 h-0.5 bg-primary/20" />
                )}
              </div>
            )
          })}
        </div>
      </div>
    </section>
  )
}
