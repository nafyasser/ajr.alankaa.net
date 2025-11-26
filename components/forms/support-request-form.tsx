"use client"

import type React from "react"

import { useState } from "react"
import { CheckCircle } from "lucide-react"

export default function SupportRequestForm() {
  const [submitted, setSubmitted] = useState(false)
  const [formData, setFormData] = useState({
    name: "",
    phone: "",
    country: "",
    city: "",
    socialStatus: "",
    financialSituation: "",
    previousUmrah: "",
    reason: "",
    referral: "",
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    console.log("Support form submitted:", formData)
    setSubmitted(true)
    setTimeout(() => setSubmitted(false), 5000)
  }

  if (submitted) {
    return (
      <div className="bg-card border border-border rounded-xl p-8 text-center">
        <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <CheckCircle size={32} className="text-primary" />
        </div>
        <h2 className="text-2xl font-bold mb-4 text-foreground">شكرًا لتقديمك</h2>
        <p className="text-foreground mb-4">
          تم استقبال طلب الدعم الخاص بك. سيقوم فريق مؤسسة العنقاء بمراجعة حالتك والتواصل معك في أقرب وقت.
        </p>
        <p className="text-muted-foreground text-sm">ندعو لك بالتوفيق والسداد.</p>
      </div>
    )
  }

  return (
    <form onSubmit={handleSubmit} className="bg-card border border-border rounded-xl p-8 space-y-6">
      <div className="bg-accent/10 border border-accent/20 rounded-lg p-4">
        <p className="text-accent text-sm font-medium">
          ℹ️ الدعم يتم تقديمه حسب القدرة والأولوية. سيتواصل معك الفريق لمزيد من التفاصيل والتحقق.
        </p>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">الاسم الكامل *</label>
        <input
          type="text"
          name="name"
          value={formData.name}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="أدخل اسمك الكامل"
        />
      </div>

      <div className="grid md:grid-cols-2 gap-4">
        <div>
          <label className="block text-sm font-medium mb-2">الدولة *</label>
          <input
            type="text"
            name="country"
            value={formData.country}
            onChange={handleChange}
            required
            className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
            placeholder="الدولة"
          />
        </div>
        <div>
          <label className="block text-sm font-medium mb-2">المدينة *</label>
          <input
            type="text"
            name="city"
            value={formData.city}
            onChange={handleChange}
            required
            className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
            placeholder="المدينة"
          />
        </div>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">الحالة الاجتماعية *</label>
        <select
          name="socialStatus"
          value={formData.socialStatus}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر الحالة الاجتماعية</option>
          <option value="single">أعزب/عزباء</option>
          <option value="married">متزوج/متزوجة</option>
          <option value="divorced">مطلق/مطلقة</option>
          <option value="widow">أرمل/أرملة</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">الوضع المالي والاجتماعي *</label>
        <textarea
          name="financialSituation"
          value={formData.financialSituation}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="اشرح وضعك المالي والاجتماعي بإيجاز"
          rows={3}
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">هل سبق لك أداء العمرة؟ *</label>
        <select
          name="previousUmrah"
          value={formData.previousUmrah}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر</option>
          <option value="yes">نعم</option>
          <option value="no">لا</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">سبب طلب الدعم *</label>
        <textarea
          name="reason"
          value={formData.reason}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="أخبرنا عن سبب طلبك للدعم"
          rows={3}
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">جهة تزكية (إن وجدت)</label>
        <input
          type="text"
          name="referral"
          value={formData.referral}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="اسم شخص أو جهة تزكيك"
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">وسيلة التواصل *</label>
        <input
          type="text"
          placeholder="رقم الهاتف أو البريد الإلكتروني"
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        />
      </div>

      <button
        type="submit"
        className="w-full py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
      >
        إرسال الطلب
      </button>
    </form>
  )
}
