Primer commit OneToOne -> Es una relación uno a uno (1:1) entre User y House:

Un User tiene una House (hasOne).
Una House pertenece a un User (belongsTo).
En base de datos se representa con houses.user_id apuntando a users.id, con:

onUpdate('cascade'): si cambia el id del usuario, se actualiza en houses.
onDelete('cascade'): si se elimina el usuario, se elimina su casa relacionada.

******************************************************************************
