import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import Link from "next/link"

export default function AboutPage() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-20 px-4 md:px-6">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl md:text-5xl font-bold text-primary mb-8 text-balance">
            عن منصّة العنقاء للرحلات المحمدية
          </h1>

          <div className="space-y-8">
            <div className="bg-card border border-border rounded-xl p-8">
              <p className="text-foreground mb-4 leading-relaxed">
                منصّة العنقاء للرحلات المحمدية هي مشروع/مبادرة من مؤسسة العنقاء، تهدف إلى تنظيم العمرة المحمدية لإحياء
                سنن الرسول ﷺ لمن يستطيع الدفع ولمن يحتاج إلى من يعينه.
              </p>
            </div>

            <div className="bg-card border border-border rounded-xl p-8">
              <h2 className="text-2xl font-bold mb-4 text-foreground">الفكرة بسيطة:</h2>
              <ul className="space-y-3">
                <li className="flex items-start gap-3">
                  <span className="text-primary font-bold mt-1">•</span>
                  <span className="text-foreground">أشخاص يحبّون العمرة ويريدون أداءها بطريقة محمّدية.</span>
                </li>
                <li className="flex items-start gap-3">
                  <span className="text-primary font-bold mt-1">•</span>
                  <span className="text-foreground">أشخاص يتمنّون العمرة ولا يملكون التكاليف.</span>
                </li>
                <li className="flex items-start gap-3">
                  <span className="text-primary font-bold mt-1">•</span>
                  <span className="text-foreground">أشخاص يحبّون أن يفتحوا باب الأجر لغيرهم.</span>
                </li>
              </ul>
              <p className="text-foreground mt-6 leading-relaxed">
                نجمع هذه الأطراف في مكان واحد، ونتولى ربطها وتنظيم الرحلة بالتعاون مع جهات موثوقة، خطوة بخطوة.
              </p>
            </div>

            <div className="bg-primary/5 border border-border rounded-xl p-8">
              <h2 className="text-2xl font-bold mb-4 text-foreground">مؤسسة العنقاء</h2>
              <p className="text-foreground">
                منصّة العنقاء للرحلات المحمدية هي مبادرة من مؤسسة العنقاء، التي تعمل على تحقيق مشاريع خيرية وإنسانية
                بكفاءة وإخلاص.
              </p>
            </div>

            <div className="text-center pt-8">
              <p className="text-muted-foreground mb-6">استعد لرحلتك الروحية المباركة معنا</p>
              <Link
                href="/register-umrah"
                className="inline-flex items-center justify-center px-8 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
              >
                ابدأ الآن
              </Link>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
