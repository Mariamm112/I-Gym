export default function CoachDashboard() {
  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Dashboard Coach</h1>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="card">
          <p className="text-gray-400 text-sm">Cours aujourd'hui</p>
          <p className="text-3xl font-bold text-lime-400">3</p>
        </div>
        <div className="card">
          <p className="text-gray-400 text-sm">Participants totaux</p>
          <p className="text-3xl font-bold text-electric-blue">45</p>
        </div>
        <div className="card">
          <p className="text-gray-400 text-sm">Taux de présence</p>
          <p className="text-3xl font-bold text-orange-400">92%</p>
        </div>
      </div>

      <div className="card">
        <h2 className="text-2xl font-bold text-white mb-4">Cours du jour</h2>
        <div className="space-y-4">
          <div className="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
            <div>
              <p className="font-semibold text-white">CrossFit Avancé</p>
              <p className="text-sm text-gray-400">08:00 - 09:00</p>
            </div>
            <button className="btn-primary px-4 py-2">Gérer</button>
          </div>
        </div>
      </div>
    </div>
  )
}
