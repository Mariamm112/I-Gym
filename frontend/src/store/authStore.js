import { create } from 'zustand'
import { persist } from 'zustand/middleware'

export const useAuthStore = create(
  persist(
    (set) => ({
      user: null,
      token: null,
      isLoading: false,
      error: null,

      setUser: (user) => set({ user }),
      setToken: (token) => set({ token }),
      setLoading: (isLoading) => set({ isLoading }),
      setError: (error) => set({ error }),

      login: async (email, password) => {
        set({ isLoading: true, error: null })
        try {
          const response = await fetch(import.meta.env.VITE_API_URL + '/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password }),
          })
          const data = await response.json()
          if (response.ok) {
            set({ user: data.user, token: data.token })
            return data
          } else {
            throw new Error(data.message || 'Erreur de connexion')
          }
        } catch (error) {
          set({ error: error.message })
          throw error
        } finally {
          set({ isLoading: false })
        }
      },

      register: async (userData) => {
        set({ isLoading: true, error: null })
        try {
          const response = await fetch(import.meta.env.VITE_API_URL + '/auth/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(userData),
          })
          const data = await response.json()
          if (response.ok) {
            set({ user: data.user, token: data.token })
            return data
          } else {
            throw new Error(data.message || 'Erreur d\'inscription')
          }
        } catch (error) {
          set({ error: error.message })
          throw error
        } finally {
          set({ isLoading: false })
        }
      },

      logout: () => set({ user: null, token: null }),

      fetchProfile: async (token) => {
        try {
          const response = await fetch(import.meta.env.VITE_API_URL + '/auth/profile', {
            headers: { Authorization: `Bearer ${token}` },
          })
          const data = await response.json()
          if (response.ok) {
            set({ user: data.user })
            return data.user
          }
        } catch (error) {
          console.error('Erreur lors de la récupération du profil:', error)
        }
      },
    }),
    {
      name: 'auth-store',
      partialize: (state) => ({ user: state.user, token: state.token }),
    }
  )
)
