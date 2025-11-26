"use client"

import Link from "next/link"
import { useState } from "react"
import { Menu, X, MapPin, Phone } from "lucide-react"
import Image from "next/image"

export default function Navigation() {
  const [isOpen, setIsOpen] = useState(false)

  const navItems = [
    { label: "الرئيسية", href: "/" },
    { label: "كيف تعمل المنصة؟", href: "/how-it-works" },
    { label: "أسجّل لأداء العمرة", href: "/register-umrah" },
    { label: "أحتاج دعمًا", href: "/request-support" },
    { label: "أريد التبرّع", href: "/donate" },
    { label: "من نحن", href: "/about" },
    { label: "الأسئلة الشائعة", href: "/faq" },
    { label: "تواصل معنا", href: "/contact" },
  ]

  return (
    <>
      <div className="bg-primary text-primary-foreground py-3 border-b border-primary/20">
        <div className="max-w-7xl mx-auto px-4 md:px-6">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-xs md:text-sm">
            <div className="flex items-center gap-2">
              <MapPin size={16} className="flex-shrink-0" />
              <span>العنوان: المهاجرين العفيف مقابل أزهار العفيف</span>
            </div>
            <div className="flex flex-col md:flex-row gap-4">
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
        </div>
      </div>

      <nav className="sticky top-0 z-50 bg-card border-b border-border shadow-sm">
        <div className="max-w-7xl mx-auto px-4 md:px-6 py-4">
          <div className="flex items-center justify-between">
            <Link href="/" className="flex items-center gap-3">
              <div className="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                <Image
                  src="/logos/rahlat-ajr-logo.png"
                  alt="منصة العنقاء للرحلات المحمدية"
                  width={40}
                  height={40}
                  className="rounded-full"
                />
              </div>
              <div className="hidden md:block text-right">
                <h1 className="font-bold text-sm text-primary">منصّة العنقاء</h1>
                <p className="text-xs text-muted-foreground">للرحلات المحمدية</p>
              </div>
            </Link>

            {/* Desktop Menu */}
            <div className="hidden md:flex items-center gap-6">
              {navItems.map((item) => (
                <Link
                  key={item.href}
                  href={item.href}
                  className="text-sm text-foreground hover:text-primary transition-colors"
                >
                  {item.label}
                </Link>
              ))}
            </div>

            {/* Mobile Menu Button */}
            <button
              onClick={() => setIsOpen(!isOpen)}
              className="md:hidden p-2 hover:bg-muted rounded-lg transition-colors"
            >
              {isOpen ? <X size={24} /> : <Menu size={24} />}
            </button>
          </div>

          {/* Mobile Menu */}
          {isOpen && (
            <div className="md:hidden pt-4 pb-4 space-y-3 border-t border-border mt-4">
              {navItems.map((item) => (
                <Link
                  key={item.href}
                  href={item.href}
                  className="block px-3 py-2 text-sm hover:bg-muted rounded-lg transition-colors"
                  onClick={() => setIsOpen(false)}
                >
                  {item.label}
                </Link>
              ))}
            </div>
          )}
        </div>
      </nav>
    </>
  )
}
