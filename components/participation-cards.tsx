import Link from "next/link"
import { Compass, Hand as Hands, Heart } from "lucide-react"

const cards = [
  {
    icon: Compass,
    title: "أداء العمرة المحمدية",
    description: "سجّل رغبتك في أداء العمرة المحمدية، وسنتواصل معك لشرح المواعيد والخطوات.",
    href: "/register-umrah",
    buttonLabel: "التسجيل للعمرة المحمدية",
  },
  {
    icon: Hands,
    title: "طلب دعم للعمرة",
    description: "إذا كنت لا تستطيع تحمّل تكاليف العمرة المحمدية، يمكنك تقديم طلب دعم ليتم دراسة حالتك.",
    href: "/request-support",
    buttonLabel: "طلب دعم",
  },
  {
    icon: Heart,
    title: "التبرّع للرحلات المحمدية",
    description: "ساهم في إرسال معتمر واحد أو أكثر في عمرة محمدية، وسنرشدك لأسهل طريقة للتبرّع.",
    href: "/donate",
    buttonLabel: "تسجيل رغبة في التبرّع",
  },
]

export default function ParticipationCards() {
  return (
    <section className="py-16 md:py-24 px-4 md:px-6">
      <div className="max-w-7xl mx-auto">
        <h2 className="text-3xl md:text-4xl font-bold text-center mb-12 text-balance">
          كيف تودّ أن تكون جزءًا من الرحلات المحمدية؟
        </h2>

        <div className="grid md:grid-cols-3 gap-6">
          {cards.map((card) => {
            const Icon = card.icon
            return (
              <div
                key={card.href}
                className="bg-card border border-border rounded-xl p-6 md:p-8 hover:border-primary hover:shadow-lg transition-all"
              >
                <div className="w-14 h-14 rounded-lg bg-primary/10 text-primary flex items-center justify-center mb-6">
                  <Icon size={28} strokeWidth={1.5} />
                </div>

                <h3 className="text-xl font-bold mb-3 text-foreground">{card.title}</h3>
                <p className="text-muted-foreground text-sm mb-6 leading-relaxed">{card.description}</p>

                <Link
                  href={card.href}
                  className="inline-block px-4 py-2 text-sm font-semibold text-primary hover:text-primary/80 transition-colors"
                >
                  {card.buttonLabel} ←
                </Link>
              </div>
            )
          })}
        </div>
      </div>
    </section>
  )
}
