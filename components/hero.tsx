import Link from "next/link"
import { ArrowLeft } from "lucide-react"

export default function Hero() {
  return (
    <section className="bg-gradient-to-b from-primary/5 to-background py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 md:px-6 text-center">
        <h1 className="text-4xl md:text-5xl font-bold text-primary mb-6 text-balance">منصّة العنقاء للرحلات المحمدية</h1>

        <p className="text-lg md:text-xl text-foreground mb-8 max-w-3xl mx-auto text-balance leading-relaxed">
          منصة روحية متخصصة في العمرة المحمدية لإحياء سنن الرسول ﷺ،
          <br />
          <span className="block mt-2">تربط بين من يرغب في أداء العمرة، ومن يحتاج دعمًا، ومن يريد أن يتبرّع.</span>
        </p>

        <div className="flex flex-col md:flex-row gap-4 justify-center">
          <Link
            href="/register-umrah"
            className="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
          >
            أسجّل لأداء العمرة المحمدية
            <ArrowLeft size={20} />
          </Link>
          <Link
            href="/request-support"
            className="inline-flex items-center justify-center gap-2 px-6 py-3 border border-primary text-primary rounded-lg font-semibold hover:bg-primary/5 transition-colors"
          >
            أحتاج دعمًا لتكاليف العمرة
            <ArrowLeft size={20} />
          </Link>
        </div>

        <p className="text-muted-foreground mt-6">
          أو يمكنك 👉{" "}
          <Link href="/donate" className="text-primary font-semibold hover:text-primary/80">
            التسجيل كراغب في التبرّع
          </Link>
        </p>
      </div>
    </section>
  )
}
