import React from 'react'
import { createRoot } from 'react-dom/client'
import './styles.css'
import { CaseStudyGrid } from './CaseStudyGrid'

function boot() {
  const roots = document.querySelectorAll<HTMLElement>('.moxie-cs-root')
  roots.forEach((el) => {
    const limit = Number(el.dataset.limit ?? '6')
    const category = String(el.dataset.category ?? '')
    createRoot(el).render(
      <React.StrictMode>
        <CaseStudyGrid limit={Number.isFinite(limit) ? limit : 6} category={category} />
      </React.StrictMode>
    )
  })
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot)
else boot()
