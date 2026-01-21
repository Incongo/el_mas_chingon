<?php

declare(strict_types=1);

namespace App\Controller;

class TimeSlotsController extends AppController
{
    public function index()
    {
        $this->Authorization->skipAuthorization();

        $timeSlots = $this->paginate($this->TimeSlots->find());
        $this->set(compact('timeSlots'));
    }

    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();

        $timeSlot = $this->TimeSlots->get($id, [
            'contain' => ['Reservations'],
        ]);

        $this->set(compact('timeSlot'));
    }

    public function add()
    {
        $this->Authorization->skipAuthorization();

        $timeSlot = $this->TimeSlots->newEmptyEntity();

        if ($this->request->is('post')) {
            $timeSlot = $this->TimeSlots->patchEntity($timeSlot, $this->request->getData());

            if ($this->TimeSlots->save($timeSlot)) {
                $this->Flash->success(__('Tramo horario creado correctamente'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('No se pudo crear el tramo horario.'));
        }

        $this->set(compact('timeSlot'));
    }

    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();

        $timeSlot = $this->TimeSlots->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $timeSlot = $this->TimeSlots->patchEntity($timeSlot, $this->request->getData());

            if ($this->TimeSlots->save($timeSlot)) {
                $this->Flash->success(__('Tramo horario actualizado'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('No se pudo actualizar el tramo horario.'));
        }

        $this->set(compact('timeSlot'));
    }

    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();

        $this->request->allowMethod(['post', 'delete']);

        $timeSlot = $this->TimeSlots->get($id);

        if ($this->TimeSlots->delete($timeSlot)) {
            $this->Flash->success(__('Tramo horario eliminado'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el tramo horario.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
