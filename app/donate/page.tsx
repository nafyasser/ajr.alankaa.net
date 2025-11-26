import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import DonationForm from "@/components/forms/donation-form"

export default function DonatePage() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-16 px-4 md:px-6">
        <div className="max-w-2xl mx-auto">
          <h1 className="text-4xl font-bold text-primary mb-4 text-balance">تسجيل رغبة في التبرّع للرحلات المحمدية</h1>
          <p className="text-muted-foreground mb-8">
            إذا أحببت أن تفتح باب أجر لغيرك في العمرة المحمدية، يمكنك تسجيل رغبتك في التبرّع، وسيتواصل معك فريق مؤسسة
            العنقاء لشرح أسهل طريقة مناسبة لك.
          </p>
          <DonationForm />
          <div className="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p className="text-sm text-blue-800">
              <strong>ملاحظة:</strong> لا نستقبل المدفوعات داخل الموقع في هذه المرحلة. يتم الترتيب للتبرّع عبر تواصل
              مباشر من فريق مؤسسة العنقاء.
            </p>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
