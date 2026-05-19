import { useAuthStore } from '../store/authStore'
import { Link } from 'react-router-dom'
import { FiBell, FiUser } from 'react-icons/fi'

export default function Navbar() {
  const { user } = useAuthStore()

  return (
    <nav className="bg-gray-800 border-b border-gray-700 px-6 py-4 flex justify-between items-center">
      <div>
        <h2 className="text-xl font-bold text-white">
          Bienvenue, {user?.firstname}!
        </h2>
      </div>

      <div className="flex items-center space-x-6">
        <button className="relative p-2 text-gray-400 hover:text-white">
          <FiBell size={24} />
          <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <Link
          to="/profile"
          className="flex items-center space-x-2 px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-300"
        >
          <FiUser size={20} />
          <span>{user?.full_name}</span>
        </Link>
      </div>
    </nav>
  )
}
