import { useEffect, useState } from 'react'
import { reservationService } from '../services/api'
import toast from 'react-hot-toast'
import { FiCalendar, FiTrash2 } from 'react-icons/fi'

export default function MyReservations() {
  const [reservations, setReservations] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadReservations()
  }, [])

  const loadReservations = async () => {
    try {
      const data = await reservationService.getMyReservations()
      setReservations(data.data || [])
    } catch (error) {
      toast.error('Erreur lors du chargement des réservations')
    } finally {
      setLoading(false)
    }
  }

  const handleCancel = async (reservationId) => {
    if (!confirm('Êtes-vous sûr de vouloir annuler cette réservation?')) return

    try {
      await reservationService.cancel(reservationId, 'Annulation par l\'utilisateur')
      toast.success('Réservation annulée')
      loadReservations()
    } catch (error) {
      toast.error('Erreur lors de l\'annulation')
    }
  }

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Mes Réservations</h1>

      {loading ? (
        <div className="text-center py-12">
          <p className="text-gray-400">Chargement...</p>
        </div>
      ) : (
        <div className="space-y-4">
          {reservations.map((reservation) => (
            <div key={reservation.id} className="card flex items-center justify-between">
              <div className="flex items-center space-x-4">
                <FiCalendar className="text-lime-400" size={32} />
                <div>
                  <h3 className="text-lg font-bold text-white">{reservation.course?.name}</h3>
                  <p className="text-gray-400 text-sm">
                    {new Date(reservation.schedule?.start_time).toLocaleTimeString('fr-FR')}
                  </p>
                  <span className={`badge ${
                    reservation.status === 'confirmed'
                      ? 'badge-success'
                      : reservation.status === 'cancelled'
                      ? 'badge-danger'
                      : 'badge-warning'
                  }`}>
                    {reservation.status}
                  </span>
                </div>
              </div>
              {reservation.status === 'confirmed' && (
                <button
                  onClick={() => handleCancel(reservation.id)}
                  className="btn-danger px-4 py-2 flex items-center space-x-2"
                >
                  <FiTrash2 />
                  <span>Annuler</span>
                </button>
              )}
            </div>
          ))}
        </div>
      )}

      {!loading && reservations.length === 0 && (
        <div className="card text-center py-12">
          <p className="text-gray-400">Aucune réservation pour le moment</p>
        </div>
      )}
    </div>
  )
}
