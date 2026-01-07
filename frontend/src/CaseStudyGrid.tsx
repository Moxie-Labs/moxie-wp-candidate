import React from 'react'
import { CaseStudy, fetchCaseStudies } from './api'

type Props = { limit: number; category: string }

export function CaseStudyGrid({ limit, category }: Props) {
  const [items, setItems] = React.useState<CaseStudy[] | null>(null)
  const [error, setError] = React.useState<string | null>(null)
  const [loading, setLoading] = React.useState(false)

  async function load() {
    setLoading(true)
    setError(null)
    try {
      const data = await fetchCaseStudies({ limit, category })
      setItems(data)
    } catch (e: any) {
      setError(e?.message ?? 'Unknown error')
      setItems([])
    } finally {
      setLoading(false)
    }
  }

  React.useEffect(() => {
    void load()
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [limit, category])

  if (loading && !items) return <div className="moxie-cs-status">Loading case studies…</div>

  if (error) {
    return (
      <div className="moxie-cs-status" role="alert">
        <p className="mb-3">Couldn’t load case studies: {error}</p>
        <button className="px-3 py-2 rounded bg-black text-white" onClick={load}>
          Retry
        </button>
      </div>
    )
  }

  if (!items || items.length === 0) return <div className="moxie-cs-status">No case studies found.</div>

  return (
    <ul className="moxie-cs-grid" aria-label="Case studies">
      {items.map((cs) => (
        <li key={cs.id} className="moxie-cs-card">
          <a href={cs.permalink}>
            {cs.image?.src ? (
              <img className="moxie-cs-img" src={cs.image.src} alt={cs.image.alt ?? ''} loading="lazy" />
            ) : (
              <div className="moxie-cs-img" aria-hidden="true" />
            )}
            <div className="moxie-cs-body">
              <h3 className="moxie-cs-title">{cs.title}</h3>
              <p className="moxie-cs-excerpt">{cs.excerpt}</p>
              {cs.categories?.length ? (
                <div className="moxie-cs-meta" aria-label="Categories">
                  {cs.categories.slice(0, 3).map((c) => (
                    <span key={c} className="moxie-cs-pill">{c}</span>
                  ))}
                </div>
              ) : null}
            </div>
          </a>
        </li>
      ))}
    </ul>
  )
}
