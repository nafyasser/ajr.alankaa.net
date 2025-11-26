import Navigation from "@/components/navigation"
import Footer from "@/components/footer"
import UmrahRegistrationForm from "@/components/forms/umrah-registration-form"

export default function RegisterUmrahPage() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <div className="py-12 md:py-16 px-4 md:px-6">
        <div className="max-w-2xl mx-auto">
          <h1 className="text-4xl font-bold text-primary mb-4 text-balance">التسجيل لأداء العمرة المحمدية</h1>
          <p className="text-muted-foreground mb-8">
            إذا كنت ترغب في أداء العمرة المحمدية لإحياء السنن، يمكنك تعبئة النموذج التالي، وسنتواصل معك لشرح التفاصيل
            والمواعيد المتاحة.
          </p>
          <UmrahRegistrationForm />
          <div className="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p className="text-sm text-blue-800">
              <strong>ملاحظة:</strong> هذا تسجيل مبدئي، وليس حجزًا نهائيًا. لا يوجد دفع إلكتروني داخل الموقع، وسيتم
              التواصل معك قبل أي خطوة مالية أو إدارية.
            </p>
          </div>
        </div>
      </div>
      <Footer />
    </main>
  )
}
