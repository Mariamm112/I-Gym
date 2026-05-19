import { Link, useLocation } from 'react-router-dom'
import { useAuthStore } from '../store/authStore'
import { FiHome, FiBook, FiCalendar, FiCard, FiShoppingBag, FiQrCode, FiSettings, FiLogOut, FiBarChart2 } from 'react-icons/fi'

export default function Sidebar() {
  const { user, logout } = useAuthStore()
  const location = useLocation()

  const isAdmin = user?.roles?.some(r => r.name === 'admin')
  const isCoach = user?.roles?.some(r => r.name === 'coach')
  const isMember = user?.roles?.some(r => r.name === 'member')

  const menuItems = [
    { path: '/', label: 'Accueil', icon: FiHome, roles: ['member'] },
    { path: '/courses', label: 'Cours', icon: FiBook, roles: ['member'] },
    { path: '/my-reservations', label: 'Mes réservations', icon: FiCalendar, roles: ['member'] },
    { path: '/membership', label: 'Abonnement', icon: FiCard, roles: ['member'] },
    { path: '/shop', label: 'Boutique', icon: FiShoppingBag, roles: ['member'] },
    { path: '/qr-code', label: 'Mon QR Code', icon: FiQrCode, roles: ['member'] },
    { path: '/coach-dashboard', label: 'Dashboard Coach', icon: FiBarChart2, roles: ['coach'] },
    { path: '/admin-dashboard', label: 'Admin', icon: FiBarChart2, roles: ['admin'] },
    { path: '/profile', label: 'Profil', icon: FiSettings, roles: ['member', 'coach', 'admin'] },
  ]

  const visibleItems = menuItems.filter(item => {
    if (item.roles.includes('admin') && isAdmin) return true
    if (item.roles.includes('coach') && isCoach) return true
    if (item.roles.includes('member') && isMember) return true
    return false
  })

  const isActive = (path) => location.pathname === path

  return (
    <aside className="w-64 bg-gray-800 border-r border-gray-700 overflow-y-auto">
      <div className="p-6 border-b border-gray-700">
        <h1 className="text-2xl font-bold text-lime-400">I-Gym</h1>
      </div>

      <nav className="p-6 space-y-2">
        {visibleItems.map((item) => {
          const Icon = item.icon
          return (
            <Link
              key={item.path}
              to={item.path}
              className={`flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors ${
                isActive(item.path)
                  ? 'bg-green-500 text-white'
                  : 'text-gray-300 hover:bg-gray-700'
              }`}
            >
              <Icon size={20} />
              <span>{item.label}</span>
            </Link>
          )
        })}
      </nav>

      <div className="p-6 border-t border-gray-700">
        <button
          onClick={() => {
            logout()
            window.location.href = '/login'
          }}
          className="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-red-500 hover:text-white transition-colors"
        >
          <FiLogOut size={20} />
          <span>Déconnexion</span>
        </button>
      </div>
    </aside>
  )
}
