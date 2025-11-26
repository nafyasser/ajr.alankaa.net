import Link from "next/link"
import { MapPin, Phone } from "lucide-react"

export default function Footer() {
  return (
    <footer className="bg-primary text-primary-foreground border-t border-primary/20 py-12">
      <div className="max-w-7xl mx-auto px-4 md:px-6">
        <div className="grid md:grid-cols-4 gap-8 mb-8">
          <div>
            <h3 className="font-bold mb-4 text-lg">منصّة العنقاء</h3>
            <p className="text-primary-foreground/80 text-sm leading-relaxed">
              منصّة العنقاء للرحلات المحمدية مبادرة من مؤسسة العنقاء لتنظيم العمرة المحمدية وإحياء السنن النبوية.
            </p>
            <div className="mt-6 space-y-3 text-sm">
              <div className="flex items-start gap-2">
                <MapPin size={16} className="flex-shrink-0 mt-0.5" />
                <span>المهاجرين العفيف مقابل أزهار العفيف</span>
              </div>
              <div className="flex items-center gap-2">
                <Phone size={16} className="flex-shrink-0" />
                <span>0998225509</span>
              </div>
              <div className="flex items-center gap-2">
                <Phone size={16} className="flex-shrink-0" />
                <span>0981024107</span>
              </div>
            </div>
          </div>
          <div>
            <h4 className="font-semibold mb-4">المعلومات</h4>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/how-it-works" className="hover:text-white transition-colors">
                  كيف تعمل المنصة؟
                </Link>
              </li>
              <li>
                <Link href="/about" className="hover:text-white transition-colors">
                  من نحن
                </Link>
              </li>
              <li>
                <Link href="/faq" className="hover:text-white transition-colors">
                  الأسئلة الشائعة
                </Link>
              </li>
            </ul>
          </div>
          <div>
            <h4 className="font-semibold mb-4">التسجيل</h4>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/register-umrah" className="hover:text-white transition-colors">
                  أسجّل لأداء العمرة
                </Link>
              </li>
              <li>
                <Link href="/request-support" className="hover:text-white transition-colors">
                  أحتاج دعمًا
                </Link>
              </li>
              <li>
                <Link href="/donate" className="hover:text-white transition-colors">
                  أريد التبرّع
                </Link>
              </li>
            </ul>
          </div>
          <div>
            <h4 className="font-semibold mb-4">أخرى</h4>
            <ul className="space-y-2 text-sm">
              <li>
                <Link href="/privacy" className="hover:text-white transition-colors">
                  سياسة الخصوصية
                </Link>
              </li>
              <li>
                <Link href="/terms" className="hover:text-white transition-colors">
                  الشروط والأحكام
                </Link>
              </li>
              <li>
                <Link href="/contact" className="hover:text-white transition-colors">
                  تواصل معنا
                </Link>
              </li>
            </ul>
          </div>
        </div>
        <div className="border-t border-primary/20 pt-8 text-center text-sm text-primary-foreground/80">
          <p className="font-medium">منصّة العنقاء للرحلات المحمدية</p>
          <p className="mt-1">مبادرة من مؤسسة العنقاء</p>
          <p className="mt-3">جميع الحقوق محفوظة © 2025</p>
        </div>
      </div>
    </footer>
  )
}
