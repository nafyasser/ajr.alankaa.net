"use client"

import type React from "react"

import { useState } from "react"
import { CheckCircle } from "lucide-react"

export default function DonationForm() {
  const [submitted, setSubmitted] = useState(false)
  const [formData, setFormData] = useState({
    name: "",
    phone: "",
    country: "",
    domestic: "yes",
    contributionType: "",
    contactMethod: "",
    preferredMethod: "",
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    console.log("Donation form submitted:", formData)
    setSubmitted(true)
    setTimeout(() => setSubmitted(false), 5000)
  }

  if (submitted) {
    return (
      <div className="bg-card border border-border rounded-xl p-8 text-center">
        <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <CheckCircle size={32} className="text-primary" />
        </div>
        <h2 className="text-2xl font-bold mb-4 text-foreground">شكرًا لك</h2>
        <p className="text-foreground mb-4">
          شكرًا على نيتك الطيبة في التبرع. سيتواصل معك فريق مؤسسة العنقاء قريبًا لاستكمال التفاصيل وطرق التحويل المتاحة.
        </p>
        <p className="text-muted-foreground text-sm">دعاؤنا لك بالخير والبركة في تبرعك.</p>
      </div>
    )
  }

  return (
    <form onSubmit={handleSubmit} className="bg-card border border-border rounded-xl p-8 space-y-6">
      <div className="bg-accent/10 border border-accent/20 rounded-lg p-4">
        <p className="text-accent text-sm font-medium">
          ℹ️ هذا النموذج لتسجيل رغبتك في التبرع فقط. لا يوجد تحويل مالي مباشر. التحويل يتم بعد التواصل من الفريق.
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

      <div>
        <label className="block text-sm font-medium mb-2">رقم الهاتف أو البريد الإلكتروني *</label>
        <input
          type="text"
          name="phone"
          value={formData.phone}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="رقم الهاتف أو البريد الإلكتروني"
        />
      </div>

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
        <label className="block text-sm font-medium mb-2">من داخل أو خارج المملكة؟ *</label>
        <select
          name="domestic"
          value={formData.domestic}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="yes">من داخل المملكة</option>
          <option value="no">من خارج المملكة</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">نوع المساهمة *</label>
        <select
          name="contributionType"
          value={formData.contributionType}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر نوع المساهمة</option>
          <option value="full">كفالة عمرة كاملة</option>
          <option value="partial">مساهمة جزئية</option>
          <option value="urgent">صندوق أشد الحالات حاجة</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">طريقة التبرع المفضّلة</label>
        <select
          name="preferredMethod"
          value={formData.preferredMethod}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر طريقة التبرع</option>
          <option value="bank">تحويل بنكي</option>
          <option value="card">بطاقة ائتمان</option>
          <option value="crypto">العملات الرقمية</option>
          <option value="other">أخرى</option>
        </select>
      </div>

      <button
        type="submit"
        className="w-full py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
      >
        تسجيل رغبتي في التبرع
      </button>
    </form>
  )
}
