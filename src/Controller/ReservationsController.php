<?php

declare(strict_types=1);

namespace App\Controller;

class ReservationsController extends AppController
{
    public function index()
    {
        $this->Authorization->skipAuthorization();

        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $upcoming = $this->Reservations->find()
            ->where([
                'Reservations.user_id' => $userId,
                'Reservations.date >=' => date('Y-m-d')
            ])
            ->contain(['Tables', 'TimeSlots'])
            ->order(['Reservations.date' => 'ASC']);

        $past = $this->Reservations->find()
            ->where([
                'Reservations.user_id' => $userId,
                'Reservations.date <' => date('Y-m-d')
            ])
            ->contain(['Tables', 'TimeSlots'])
            ->order(['Reservations.date' => 'DESC']);

        $this->set(compact('upcoming', 'past'));
    }

    public function availability()
    {
        $this->Authorization->skipAuthorization();

        $date = $this->request->getQuery('date') ?? date('Y-m-d');

        // Mesas
        $tables = $this->Reservations->Tables->find()
            ->order(['number' => 'ASC']);

        // Tramos horarios
        $timeSlots = $this->Reservations->TimeSlots->find()
            ->order(['start_time' => 'ASC']);

        // Reservas del día agrupadas por mesa
        $reservations = $this->Reservations->find()
            ->where(['date' => $date])
            ->contain(['Tables', 'TimeSlots', 'Users'])
            ->all()
            ->groupBy('table_id')
            ->toArray(); // ← IMPORTANTE

        $this->set(compact('date', 'tables', 'timeSlots', 'reservations'));
    }

    public function add()
    {
        $this->Authorization->skipAuthorization();

        $reservation = $this->Reservations->newEmptyEntity();

        if ($this->request->is('post')) {

            $data = $this->request->getData();
            $data['user_id'] = $this->request->getAttribute('identity')->getIdentifier();

            $reservation = $this->Reservations->patchEntity($reservation, $data);

            if ($this->Reservations->save($reservation)) {
                $this->Flash->success(__('Reserva realizada correctamente.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('No se pudo realizar la reserva. Verifica disponibilidad.'));
        }

        $tables = $this->Reservations->Tables->find('list');
        $timeSlots = $this->Reservations->TimeSlots->find('list');

        $this->set(compact('reservation', 'tables', 'timeSlots'));
    }

    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();

        $this->request->allowMethod(['post', 'delete']);

        $reservation = $this->Reservations->get($id);

        $userId = $this->request->getAttribute('identity')->getIdentifier();
        if ($reservation->user_id !== $userId) {
            $this->Flash->error(__('No puedes eliminar reservas de otros usuarios.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Reservations->delete($reservation)) {
            $this->Flash->success(__('Reserva eliminada.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar la reserva.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
