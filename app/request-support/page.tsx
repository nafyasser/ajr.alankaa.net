import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import SupportRequestForm from "@/components/forms/support-request-form"

export default function RequestSupportPage() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-16 px-4 md:px-6">
        <div className="max-w-2xl mx-auto">
          <h1 className="text-4xl font-bold text-primary mb-4 text-balance">طلب دعم لتكاليف العمرة المحمدية</h1>
          <p className="text-muted-foreground mb-8">
            إن كنت تتمنّى أداء العمرة المحمدية ولا تملك القدرة على تحمّل تكاليفها، يمكنك تقديم طلب دعم، وسنحاول – قدر
            المستطاع – ربطك بفرص دعم متاحة حسب الأولوية والإمكان.
          </p>
          <SupportRequestForm />
          <div className="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p className="text-sm text-blue-800">
              <strong>ملاحظة:</strong> دعم الحالات يعتمد على التبرّعات المتوفرة، وقد لا يمكن قبول كل الطلبات في مرحلة
              الإطلاق الأولى.
            </p>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
