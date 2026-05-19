import { useEffect, useState } from 'react'
import { courseService, reservationService } from '../services/api'
import toast from 'react-hot-toast'
import { FiFilter, FiPlus } from 'react-icons/fi'

export default function CoursesPage() {
  const [courses, setCourses] = useState([])
  const [categories, setCategories] = useState([])
  const [selectedCategory, setSelectedCategory] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadCourses()
    loadCategories()
  }, [selectedCategory])

  const loadCourses = async () => {
    try {
      const params = selectedCategory ? { category: selectedCategory } : {}
      const data = await courseService.getAll(params)
      setCourses(data.data || [])
    } catch (error) {
      toast.error('Erreur lors du chargement des cours')
    } finally {
      setLoading(false)
    }
  }

  const loadCategories = async () => {
    try {
      const data = await courseService.getCategories()
      setCategories(data)
    } catch (error) {
      console.error(error)
    }
  }

  const handleReserve = async (courseId) => {
    try {
      const slots = await reservationService.getAvailableSlots(courseId)
      if (slots.length === 0) {
        toast.error('Aucun créneau disponible')
        return
      }
      // Ouvrir un modal pour sélectionner le créneau
      toast.success('Sélectionnez votre créneau')
    } catch (error) {
      toast.error('Erreur')
    }
  }

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Nos Cours</h1>

      {/* Filtres */}
      <div className="flex items-center space-x-4">
        <div className="flex items-center space-x-2">
          <FiFilter className="text-lime-400" />
          <select
            value={selectedCategory || ''}
            onChange={(e) => setSelectedCategory(e.target.value || null)}
            className="input-field"
          >
            <option value="">Toutes les catégories</option>
            {categories.map((cat) => (
              <option key={cat.id} value={cat.id}>
                {cat.name}
              </option>
            ))}
          </select>
        </div>
      </div>

      {/* Liste des cours */}
      {loading ? (
        <div className="text-center py-12">
          <p className="text-gray-400">Chargement des cours...</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {courses.map((course) => (
            <div key={course.id} className="card hover:shadow-lg transition-shadow">
              <div className="mb-4">
                <h3 className="text-xl font-bold text-lime-400">{course.name}</h3>
                <p className="text-sm text-gray-400">{course.category?.name}</p>
              </div>
              <p className="text-gray-300 text-sm mb-4">{course.description}</p>
              <div className="space-y-2 text-sm mb-4">
                <p className="text-gray-400">Durée: <span className="text-white">{course.duration_minutes} min</span></p>
                <p className="text-gray-400">Coach: <span className="text-white">{course.coach?.user?.full_name}</span></p>
                <p className="text-gray-400">Niveau: <span className="text-white">{course.difficulty_level}</span></p>
              </div>
              <button
                onClick={() => handleReserve(course.id)}
                className="w-full btn-primary flex items-center justify-center space-x-2"
              >
                <FiPlus />
                <span>Réserver</span>
              </button>
            </div>
          ))}
        </div>
      )}

      {!loading && courses.length === 0 && (
        <div className="card text-center py-12">
          <p className="text-gray-400">Aucun cours disponible</p>
        </div>
      )}
    </div>
  )
}
