import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import ContactForm from "@/components/forms/contact-form"
import { Phone, MessageSquare, Mail } from "lucide-react"

export default function ContactPage() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-20 px-4 md:px-6">
        <div className="max-w-7xl mx-auto">
          <h1 className="text-4xl md:text-5xl font-bold text-primary mb-8 text-balance">تواصل معنا</h1>

          <p className="text-lg text-muted-foreground mb-12 max-w-3xl">
            إذا كان لديك سؤال، استفسار، أو رغبة في التعاون مع المنصّة، يمكنك مراسلتنا عبر النموذج، أو عبر رقم واتساب
            الرسمي.
          </p>

          <div className="grid md:grid-cols-3 gap-6 mb-12">
            <div className="bg-card border border-border rounded-xl p-6 text-center">
              <div className="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4 text-primary">
                <Phone size={24} />
              </div>
              <h3 className="font-bold mb-2 text-foreground">الهاتف</h3>
              <p className="text-muted-foreground text-sm">+966 XX XXXX XXXX</p>
            </div>
            <div className="bg-card border border-border rounded-xl p-6 text-center">
              <div className="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-4 text-accent">
                <MessageSquare size={24} />
              </div>
              <h3 className="font-bold mb-2 text-foreground">واتساب</h3>
              <p className="text-muted-foreground text-sm">+966 XX XXXX XXXX</p>
            </div>
            <div className="bg-card border border-border rounded-xl p-6 text-center">
              <div className="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4 text-primary">
                <Mail size={24} />
              </div>
              <h3 className="font-bold mb-2 text-foreground">البريد الإلكتroني</h3>
              <p className="text-muted-foreground text-sm">info@alaqab.sa</p>
            </div>
          </div>

          <div className="grid md:grid-cols-2 gap-8 max-w-4xl">
            <div>
              <h2 className="text-2xl font-bold mb-4 text-foreground">أرسل لنا رسالة</h2>
              <ContactForm />
            </div>
            <div>
              <h2 className="text-2xl font-bold mb-4 text-foreground">معلومات مهمة</h2>
              <div className="bg-card border border-border rounded-xl p-6 space-y-4">
                <div>
                  <h3 className="font-bold text-foreground mb-2">قناة التواصل الرسمية</h3>
                  <p className="text-muted-foreground text-sm">
                    تأكد من أن تتواصل معك الجهات الرسمية عبر الأرقام والقنوات المدرجة في هذه الصفحة فقط.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
