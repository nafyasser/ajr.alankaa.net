"use client"

import { useState } from "react"
import { ChevronDown } from "lucide-react"

interface FAQItem {
  question: string
  answer: string
}

export default function FAQAccordion({ items }: { items: FAQItem[] }) {
  const [openIndex, setOpenIndex] = useState<number | null>(null)

  return (
    <div className="space-y-3">
      {items.map((item, index) => (
        <div key={index} className="bg-card border border-border rounded-lg overflow-hidden">
          <button
            onClick={() => setOpenIndex(openIndex === index ? null : index)}
            className="w-full px-6 py-4 flex items-center justify-between hover:bg-muted/50 transition-colors text-right"
          >
            <ChevronDown
              size={20}
              className={`text-primary transition-transform ${openIndex === index ? "rotate-180" : ""}`}
            />
            <h3 className="text-lg font-semibold text-foreground">{item.question}</h3>
          </button>
          {openIndex === index && (
            <div className="px-6 py-4 bg-muted/20 border-t border-border">
              <p className="text-foreground">{item.answer}</p>
            </div>
          )}
        </div>
      ))}
    </div>
  )
}
