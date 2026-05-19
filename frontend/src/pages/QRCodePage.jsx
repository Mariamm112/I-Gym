import { useEffect, useState } from 'react'
import { qrCodeService } from '../services/api'
import toast from 'react-hot-toast'
import { FiDownload, FiRefreshCw } from 'react-icons/fi'

export default function QRCodePage() {
  const [qrCode, setQRCode] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadQRCode()
  }, [])

  const loadQRCode = async () => {
    try {
      const data = await qrCodeService.getMyQRCode()
      setQRCode(data)
    } catch (error) {
      toast.error('Erreur lors du chargement')
    } finally {
      setLoading(false)
    }
  }

  const handleRegenerate = async () => {
    try {
      await qrCodeService.regenerate()
      toast.success('QR code régénéré!')
      loadQRCode()
    } catch (error) {
      toast.error('Erreur')
    }
  }

  const handleDownload = async () => {
    try {
      const response = await qrCodeService.download()
      const blob = await response.blob()
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = 'qrcode.png'
      a.click()
      toast.success('QR code téléchargé!')
    } catch (error) {
      toast.error('Erreur')
    }
  }

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Mon QR Code</h1>

      {loading ? (
        <div className="text-center py-12">
          <p className="text-gray-400">Chargement...</p>
        </div>
      ) : qrCode ? (
        <div className="card">
          <div className="space-y-6">
            <div className="text-center">
              <p className="text-gray-400 mb-4">Votre code d'accès personnel</p>
              <img
                src={qrCode.path}
                alt="QR Code"
                className="w-64 h-64 mx-auto bg-white p-4 rounded-lg"
              />
              <p className="text-gray-400 mt-4">{qrCode.code}</p>
            </div>

            <div className="bg-blue-900 border border-blue-700 rounded-lg p-4">
              <p className="text-blue-200 text-sm">
                ℹ️ <strong>Conseil:</strong> Gardez ce QR code avec vous pour accéder aux salles et valider vos présences automatiquement aux cours.
              </p>
            </div>

            <div className="flex items-center space-x-4">
              <button
                onClick={handleDownload}
                className="flex-1 btn-secondary flex items-center justify-center space-x-2"
              >
                <FiDownload />
                <span>Télécharger</span>
              </button>
              <button
                onClick={handleRegenerate}
                className="flex-1 btn-primary flex items-center justify-center space-x-2"
              >
                <FiRefreshCw />
                <span>Régénérer</span>
              </button>
            </div>
          </div>
        </div>
      ) : (
        <div className="card text-center py-12">
          <p className="text-gray-400">Erreur: QR code non trouvé</p>
        </div>
      )}
    </div>
  )
}
