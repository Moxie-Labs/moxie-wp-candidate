export type CaseStudy = {
  id: number
  title: string
  excerpt: string
  permalink: string
  image: { src: string | null; alt: string | null }
  categories: string[]
}

export async function fetchCaseStudies(params: { limit: number; category: string }) {
  const qs = new URLSearchParams()
  qs.set('limit', String(params.limit))
  if (params.category) qs.set('category', params.category)

  const url = `/wp-json/moxie/v1/case-studies?${qs.toString()}`
  const res = await fetch(url, { headers: { Accept: 'application/json' } })
  if (!res.ok) throw new Error(`Request failed: ${res.status}`)
  return (await res.json()) as CaseStudy[]
}
