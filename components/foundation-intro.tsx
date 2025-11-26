import Link from "next/link"
import Image from "next/image"

export default function FoundationIntro() {
  return (
    <section className="py-16 md:py-24 px-4 md:px-6">
      <div className="max-w-4xl mx-auto text-center">
        <div className="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
          <Image src="/logos/al-anqa-logo.png" alt="مؤسسة العنقاء" width={60} height={60} className="rounded-full" />
        </div>
        <h2 className="text-3xl md:text-4xl font-bold mb-6 text-balance">مبادرة من مؤسسة العنقاء</h2>
        <p className="text-lg text-foreground mb-8 leading-relaxed">
          هذه المنصّة هي مبادرة من مؤسسة العنقاء، وُجدت لتكون جسرًا بين أهل الخير، ومن يتمنّون أداء العمرة المحمدية ولا
          يملكون القدرة المادية، مع التزام بالشفافية واحترام خصوصية الجميع.
        </p>
        <Link
          href="/about"
          className="inline-flex items-center gap-2 text-primary font-semibold hover:text-primary/80 transition-colors"
        >
          معرفة المزيد عن مؤسسة العنقاء
          <span>←</span>
        </Link>
      </div>
    </section>
  )
}
