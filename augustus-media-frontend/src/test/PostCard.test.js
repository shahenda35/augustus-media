import { describe, it, expect, beforeEach, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import PostCard from '../components/PostCard.vue'

vi.mock('../store/auth', () => ({
  useAuthStore: () => ({
    user: { id: 123, name: 'John Doe', role: 'editor' },
    isLoggedIn: true,
    isAdmin: false,
    isEditor: true,
  }),
}))

vi.mock('../store/posts', () => ({
  usePostsStore: () => ({}),
}))

vi.mock('vue-router', () => ({
  RouterLink: {
    name: 'RouterLink',
    props: ['to'],
    template: '<a :href="to"><slot /></a>',
  },
}))

describe('PostCard Component', () => {
  const mockPost = {
    id: 1,
    title: 'Test News Article',
    short_description: 'This is a test description',
    views: 42,
    published_at: '2024-01-01T00:00:00Z',
    status: 'published',
    image: 'https://example.com/image.jpg',
    user_id: 123,
  }

  beforeEach(() => {
    const pinia = createPinia()
    setActivePinia(pinia)
  })

  it('renders post information correctly', () => {
    const wrapper = mount(PostCard, {
      props: { post: mockPost },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    expect(wrapper.text()).toContain('Test News Article')
    expect(wrapper.text()).toContain('This is a test description')
    expect(wrapper.text()).toContain('42')
    expect(wrapper.text()).toContain('published')
  })

  it('displays image when provided', () => {
    const wrapper = mount(PostCard, {
      props: { post: mockPost },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    const image = wrapper.find('img')
    expect(image.exists()).toBe(true)
    expect(image.attributes('src')).toBe(mockPost.image)
    expect(image.attributes('alt')).toBe(mockPost.title)
  })

  it('handles missing image gracefully', () => {
    const postWithoutImage = { ...mockPost, image: null }
    const wrapper = mount(PostCard, {
      props: { post: postWithoutImage },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    const image = wrapper.find('img')
    expect(image.exists()).toBe(false)
  })

  it('shows edit and delete buttons for post owner who is editor', () => {
    const wrapper = mount(PostCard, {
      props: { post: mockPost },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    const editButton = wrapper.find('button:first-of-type')
    const deleteButton = wrapper.find('button:last-of-type')
    
    expect(editButton.exists()).toBe(true)
    expect(deleteButton.exists()).toBe(true)
    expect(editButton.text()).toContain('Edit')
    expect(deleteButton.text()).toContain('Delete')
  })

  it('emits edit event when edit button is clicked', async () => {
    const wrapper = mount(PostCard, {
      props: { post: mockPost },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    const editButton = wrapper.find('button:first-of-type')
    await editButton.trigger('click')

    expect(wrapper.emitted('edit')).toBeTruthy()
    expect(wrapper.emitted('edit')[0]).toEqual([mockPost])
  })

  it('emits delete event when delete button is clicked', async () => {
    const wrapper = mount(PostCard, {
      props: { post: mockPost },
      global: {
        plugins: [createPinia()],
        stubs: {
          'router-link': {
            template: '<div class="router-link-stub"><slot /></div>',
            props: ['to']
          },
        },
      },
    })

    const deleteButton = wrapper.find('button:last-of-type')
    await deleteButton.trigger('click')

    expect(wrapper.emitted('delete')).toBeTruthy()
    expect(wrapper.emitted('delete')[0]).toEqual([mockPost])
  })
})
