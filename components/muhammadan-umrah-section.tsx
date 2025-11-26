import Link from "next/link"
import { Sparkles } from "lucide-react"

export default function MuhammadanUmrahSection() {
  return (
    <section className="bg-primary/5 py-16 md:py-24 px-4 md:px-6 border-y border-border">
      <div className="max-w-4xl mx-auto">
        <div className="bg-card border border-border rounded-xl p-8 md:p-12 text-center">
          <div className="w-16 h-16 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-6">
            <Sparkles size={32} className="text-primary" strokeWidth={1.5} />
          </div>
          <h2 className="text-3xl md:text-4xl font-bold mb-4 text-primary text-balance">ما هي العمرة المحمدية؟</h2>
          <p className="text-foreground text-lg mb-8 leading-relaxed">
            العمرة المحمدية هي رحلة عمرة تُبنى على إحياء السنن النبوية في السفر والعبادة: من آداب الخروج، والدعاء، وأذكار
            الطريق، وطريقة أداء المناسك كما ورد عن النبي ﷺ. هدفها أن لا تكون العمرة مجرد زيارة، بل رحلة تغيير حقيقية في
            القلب والسلوك.
          </p>
          <Link
            href="/register-umrah"
            className="inline-flex items-center justify-center px-8 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
          >
            أودّ التسجيل في العمرة المحمدية
          </Link>
        </div>
      </div>
    </section>
  )
}
