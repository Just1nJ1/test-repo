from flask import Flask, jsonify, request
import sqlite3
import os

app = Flask(__name__)

# Database file
DB_FILE = 'items.db'

def get_db_connection():
    conn = sqlite3.connect(DB_FILE)
    conn.row_factory = sqlite3.Row  # Allows dictionary-like access
    return conn

# Initialize database and create table if it doesn't exist
def init_db():
    conn = get_db_connection()
    conn.execute('''
        CREATE TABLE IF NOT EXISTS items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT
        )
    ''')
    conn.commit()
    conn.close()

@app.route('/items', methods=['GET'])
def get_items():
    conn = get_db_connection()
    items = conn.execute('SELECT * FROM items').fetchall()
    conn.close()
    return jsonify([dict(item) for item in items])

@app.route('/items', methods=['POST'])
def add_item():
    data = request.json
    conn = get_db_connection()
    conn.execute('INSERT INTO items (name, description) VALUES (?, ?)',
                 (data['name'], data.get('description')))
    conn.commit()
    item_id = conn.execute('SELECT last_insert_rowid() as id').fetchone()['id']
    conn.close()
    return jsonify({'id': item_id, 'name': data['name'], 'description': data.get('description')}), 201

@app.route('/items/<int:item_id>', methods=['PUT'])
def update_item(item_id):
    data = request.json
    conn = get_db_connection()
    conn.execute('UPDATE items SET name = ?, description = ? WHERE id = ?',
                 (data['name'], data.get('description'), item_id))
    conn.commit()
    conn.close()
    return jsonify({'message': 'Updated'})

@app.route('/items/<int:item_id>', methods=['DELETE'])
def delete_item(item_id):
    conn = get_db_connection()
    conn.execute('DELETE FROM items WHERE id = ?', (item_id,))
    conn.commit()
    conn.close()
    return jsonify({'message': 'Deleted'})

if __name__ == '__main__':
    init_db()
    app.run(debug=True, host='0.0.0.0', port=5000)
