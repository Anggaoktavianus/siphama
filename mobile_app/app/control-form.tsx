import React, { useState, useEffect } from 'react';
import { StyleSheet, View, Text, TextInput, ScrollView, TouchableOpacity, Alert, ActivityIndicator, Modal, FlatList, KeyboardAvoidingView, Platform } from 'react-native';
import { useRouter, Stack, useLocalSearchParams } from 'expo-router';
import api from '@/services/api';
import { FontAwesome } from '@expo/vector-icons';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';
import DateTimePicker from '@react-native-community/datetimepicker';

interface DropdownItem {
    id: number;
    [key: string]: any;
}

export default function ControlFormScreen() {
    const router = useRouter();
    const [loading, setLoading] = useState(false);
    const [submitting, setSubmitting] = useState(false);

    // Data for dropdowns
    const [attacks, setAttacks] = useState<DropdownItem[]>([]);

    // Form State
    const [formData, setFormData] = useState({
        pest_attack_id: '',
        control_date: new Date().toISOString().split('T')[0],

        // Areas
        pesticide_chemical_area: '0',
        pesticide_biological_area: '0',
        eradication_area: '0',
        other_method_area: '0',

        // Details
        control_method_description: '',
        eradication_method: '',
        other_method: '',

        // Cost & Effectiveness
        cost: '',
        effectiveness_percentage: '',
        notes: '',
    });

    const [totalControlArea, setTotalControlArea] = useState(0);

    // Modal State
    const [modalVisible, setModalVisible] = useState(false);
    const [showDatePicker, setShowDatePicker] = useState(false);

    const onChangeDate = (event: any, selectedDate?: Date) => {
        const currentDate = selectedDate || new Date(formData.control_date);
        setShowDatePicker(Platform.OS === 'ios');
        setFormData({ ...formData, control_date: currentDate.toISOString().split('T')[0] });
    };

    useEffect(() => {
        fetchAttacks();
    }, []);

    useEffect(() => {
        calculateTotal();
    }, [
        formData.pesticide_chemical_area,
        formData.pesticide_biological_area,
        formData.eradication_area,
        formData.other_method_area
    ]);

    const fetchAttacks = async () => {
        setLoading(true);
        try {
            const response = await api.get('/attacks');
            setAttacks(response.data.data);
        } catch (error) {
            console.error('Error fetching attacks', error);
            Alert.alert('Error', 'Gagal memuat data serangan');
        } finally {
            setLoading(false);
        }
    };

    const calculateTotal = () => {
        const chemical = parseFloat(formData.pesticide_chemical_area) || 0;
        const biological = parseFloat(formData.pesticide_biological_area) || 0;
        const eradication = parseFloat(formData.eradication_area) || 0;
        const other = parseFloat(formData.other_method_area) || 0;

        setTotalControlArea(chemical + biological + eradication + other);
    };

    const { id: controlId } = useLocalSearchParams();
    const isEditMode = !!controlId;

    useEffect(() => {
        if (isEditMode) {
            fetchControlDetail();
        }
    }, [controlId]);

    const fetchControlDetail = async () => {
        setLoading(true);
        try {
            const response = await api.get(`/controls/${controlId}`);
            const data = response.data.data || response.data;

            setFormData({
                pest_attack_id: data.pest_attack_id?.toString() || '',
                control_date: data.control_date,

                // Areas
                pesticide_chemical_area: data.pesticide_chemical_area?.toString() || '0',
                pesticide_biological_area: data.pesticide_biological_area?.toString() || '0',
                eradication_area: data.eradication_area?.toString() || '0',
                other_method_area: data.other_method_area?.toString() || '0',

                // Details
                control_method_description: data.control_method_description || '',
                eradication_method: data.eradication_method || '',
                other_method: data.other_method || '',

                // Cost & Effectiveness
                cost: data.cost?.toString() || '',
                effectiveness_percentage: data.effectiveness_percentage?.toString() || '',
                notes: data.notes || '',
            });

        } catch (error) {
            console.error('Error fetching control detail for edit', error);
            Alert.alert('Error', 'Gagal memuat data pengendalian');
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = async () => {
        if (!formData.pest_attack_id || !formData.control_date) {
            Alert.alert('Validasi', 'Mohon pilih Serangan dan Tanggal Pengendalian');
            return;
        }

        if (!formData.control_method_description) {
            Alert.alert('Validasi', 'Mohon isi Deskripsi Metode');
            return;
        }

        setSubmitting(true);
        try {
            if (isEditMode) {
                await api.put(`/controls/${controlId}`, formData);
                Alert.alert('Sukses', 'Laporan pengendalian berhasil diperbarui', [
                    { text: 'OK', onPress: () => router.back() }
                ]);
            } else {
                await api.post('/controls', formData);
                Alert.alert('Sukses', 'Laporan pengendalian berhasil disimpan', [
                    { text: 'OK', onPress: () => router.back() }
                ]);
            }
        } catch (error: any) {
            console.error('Submit error', error);
            const msg = error.response?.data?.message || 'Gagal menyimpan laporan';
            Alert.alert('Error', msg);
        } finally {
            setSubmitting(false);
        }
    };

    const handleSelect = (item: DropdownItem) => {
        setFormData({ ...formData, pest_attack_id: item.id.toString() });
        setModalVisible(false);
    };

    const getDisplayValue = () => {
        const attack = attacks.find(a => a.id.toString() === formData.pest_attack_id);
        if (!attack) return 'Pilih Serangan yang Dikendalikan';

        // @ts-ignore
        const village = attack.village?.name || attack.planting_area?.village?.name || '-';
        // @ts-ignore
        const pest = attack.pest_type?.name || '-';
        // @ts-ignore
        const date = format(new Date(attack.observation_date), 'dd MMM yyyy', { locale: id });

        return `${date} | ${village} | ${pest}`;
    };

    return (
        <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : undefined} style={{ flex: 1 }}>
            <ScrollView style={styles.container}>
                <Stack.Screen options={{
                    title: isEditMode ? 'Edit Pengendalian' : 'Lapor Pengendalian',
                    headerStyle: { backgroundColor: '#116D3C' },
                    headerTintColor: '#fff',
                }} />

                {loading ? (
                    <ActivityIndicator size="large" color="#116D3C" style={{ marginTop: 20 }} />
                ) : (
                    <View style={styles.form}>

                        {/* 1. Pilih Serangan */}
                        <Text style={styles.groupTitle}>Info Dasar</Text>

                        <Text style={styles.label}>Pilih Laporan Serangan *</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => setModalVisible(true)}>
                            <Text style={styles.selectText}>{getDisplayValue()}</Text>
                            <FontAwesome name="chevron-down" size={14} color="#666" />
                        </TouchableOpacity>

                        <Text style={styles.label}>Tanggal Pengendalian *</Text>
                        <TouchableOpacity style={styles.selectButton} onPress={() => setShowDatePicker(true)}>
                            <Text style={styles.selectText}>
                                {format(new Date(formData.control_date), 'EEEE, dd MMMM yyyy', { locale: id })}
                            </Text>
                            <FontAwesome name="calendar" size={14} color="#666" />
                        </TouchableOpacity>

                        {showDatePicker && (
                            <DateTimePicker
                                testID="dateTimePicker"
                                value={new Date(formData.control_date)}
                                mode="date"
                                display={Platform.OS === 'ios' ? 'spinner' : 'default'}
                                onChange={onChangeDate}
                            />
                        )}

                        {/* 2. Metode Pengendalian */}
                        <View style={styles.divider} />
                        <Text style={styles.groupTitle}>Metode Pengendalian</Text>

                        <View style={styles.grid}>
                            <View style={styles.col}>
                                <Text style={[styles.inputLabel, { color: '#1976d2' }]}>Pestisida Kimia (Ha)</Text>
                                <TextInput
                                    style={styles.numberInput}
                                    keyboardType="numeric"
                                    value={formData.pesticide_chemical_area}
                                    onChangeText={t => setFormData({ ...formData, pesticide_chemical_area: t })}
                                    placeholder="0"
                                />
                            </View>
                            <View style={styles.col}>
                                <Text style={[styles.inputLabel, { color: '#2e7d32' }]}>Pestisida Hayati (Ha)</Text>
                                <TextInput
                                    style={styles.numberInput}
                                    keyboardType="numeric"
                                    value={formData.pesticide_biological_area}
                                    onChangeText={t => setFormData({ ...formData, pesticide_biological_area: t })}
                                    placeholder="0"
                                />
                            </View>
                            <View style={styles.col}>
                                <Text style={[styles.inputLabel, { color: '#ef6c00' }]}>Pemberantasan (Ha)</Text>
                                <TextInput
                                    style={styles.numberInput}
                                    keyboardType="numeric"
                                    value={formData.eradication_area}
                                    onChangeText={t => setFormData({ ...formData, eradication_area: t })}
                                    placeholder="0"
                                />
                            </View>
                            <View style={styles.col}>
                                <Text style={[styles.inputLabel, { color: '#0288d1' }]}>Metode Lain (Ha)</Text>
                                <TextInput
                                    style={styles.numberInput}
                                    keyboardType="numeric"
                                    value={formData.other_method_area}
                                    onChangeText={t => setFormData({ ...formData, other_method_area: t })}
                                    placeholder="0"
                                />
                            </View>
                        </View>

                        <View style={styles.summaryBox}>
                            <View style={styles.summaryItem}>
                                <Text style={[styles.summaryLabel, { color: '#fff' }]}>Total Luas Pengendalian</Text>
                                <Text style={[styles.summaryValue, { color: '#fff', fontSize: 18 }]}>{totalControlArea.toFixed(2)} Ha</Text>
                            </View>
                        </View>

                        {/* 3. Detail Metode */}
                        <Text style={styles.label}>Deskripsi Metode *</Text>
                        <TextInput
                            style={[styles.input, styles.textArea]}
                            value={formData.control_method_description}
                            onChangeText={(text) => setFormData({ ...formData, control_method_description: text })}
                            multiline
                            numberOfLines={3}
                            placeholder="Jelaskan metode pengendalian..."
                        />

                        <View style={styles.row}>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Metode Pemberantasan</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.eradication_method}
                                    onChangeText={(t) => setFormData({ ...formData, eradication_method: t })}
                                    placeholder="Contoh: Cabut & Bakar"
                                />
                            </View>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Metode Lain</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.other_method}
                                    onChangeText={(t) => setFormData({ ...formData, other_method: t })}
                                    placeholder="Contoh: Perangkap"
                                />
                            </View>
                        </View>

                        {/* 4. Biaya & Efektivitas */}
                        <View style={styles.divider} />
                        <Text style={styles.groupTitle}>Biaya & Efektivitas</Text>

                        <View style={styles.row}>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Biaya (Rp)</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.cost}
                                    onChangeText={(t) => setFormData({ ...formData, cost: t })}
                                    keyboardType="numeric"
                                    placeholder="0"
                                />
                            </View>
                            <View style={styles.halfCol}>
                                <Text style={styles.label}>Efektivitas (%)</Text>
                                <TextInput
                                    style={styles.input}
                                    value={formData.effectiveness_percentage}
                                    onChangeText={(t) => setFormData({ ...formData, effectiveness_percentage: t })}
                                    keyboardType="numeric"
                                    placeholder="0-100"
                                />
                            </View>
                        </View>

                        <Text style={styles.label}>Catatan Tambahan</Text>
                        <TextInput
                            style={[styles.input, styles.textArea]}
                            value={formData.notes}
                            onChangeText={(text) => setFormData({ ...formData, notes: text })}
                            multiline
                            numberOfLines={3}
                            placeholder="Catatan..."
                        />

                        <TouchableOpacity
                            style={styles.submitButton}
                            onPress={handleSubmit}
                            disabled={submitting}
                        >
                            {submitting ? (
                                <ActivityIndicator color="#fff" />
                            ) : (
                                <Text style={styles.submitButtonText}>Simpan Pengendalian</Text>
                            )}
                        </TouchableOpacity>

                    </View>
                )}

                {/* Selection Modal for Attacks */}
                <Modal
                    animationType="slide"
                    transparent={true}
                    visible={modalVisible}
                    onRequestClose={() => setModalVisible(false)}
                >
                    <View style={styles.modalOverlay}>
                        <View style={styles.modalContent}>
                            <View style={styles.modalHeader}>
                                <Text style={styles.modalTitle}>Pilih Data Serangan</Text>
                                <TouchableOpacity onPress={() => setModalVisible(false)}>
                                    <Text style={styles.closeText}>Tutup</Text>
                                </TouchableOpacity>
                            </View>
                            <FlatList
                                data={attacks}
                                keyExtractor={(item) => item.id.toString()}
                                renderItem={({ item }) => (
                                    <TouchableOpacity style={styles.modalItem} onPress={() => handleSelect(item)}>
                                        {/* @ts-ignore */}
                                        <Text style={styles.itemTextBold}>
                                            {format(new Date(item.observation_date), 'EEEE, dd MMMM yyyy', { locale: id })}
                                        </Text>
                                        {/* @ts-ignore */}
                                        <Text style={styles.itemText}>{item.village?.name || item.planting_area?.village?.name || '-'} - {item.pest_type?.name}</Text>
                                        {/* @ts-ignore */}
                                        <Text style={styles.itemSubText}>Luas: {item.total_attack_area} Ha</Text>
                                    </TouchableOpacity>
                                )}
                            />
                        </View>
                    </View>
                </Modal>

            </ScrollView>
        </KeyboardAvoidingView>
    );
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: '#fff',
    },
    form: {
        padding: 20,
        paddingBottom: 50,
    },
    groupTitle: {
        fontSize: 18,
        fontWeight: 'bold',
        color: '#116D3C',
        marginBottom: 15,
        marginTop: 5,
    },
    label: {
        fontSize: 14,
        fontWeight: '600',
        marginBottom: 6,
        color: '#333',
        marginTop: 10,
    },
    input: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 8,
        padding: 12,
        fontSize: 16,
        backgroundColor: '#fff',
    },
    selectButton: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 8,
        padding: 12,
        backgroundColor: '#fff',
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    selectText: {
        fontSize: 16,
        color: '#333',
    },
    textArea: {
        height: 80,
        textAlignVertical: 'top',
    },
    grid: {
        flexDirection: 'row',
        flexWrap: 'wrap',
        justifyContent: 'space-between',
        marginBottom: 10,
    },
    col: {
        width: '48%',
        marginBottom: 10,
    },
    inputLabel: {
        fontSize: 12,
        fontWeight: 'bold',
        marginBottom: 4,
    },
    numberInput: {
        borderWidth: 1,
        borderColor: '#ddd',
        borderRadius: 6,
        padding: 8,
        fontSize: 14,
        backgroundColor: '#fff',
        textAlign: 'center',
    },
    row: {
        flexDirection: 'row',
        justifyContent: 'space-between',
    },
    halfCol: {
        width: '48%',
    },
    divider: {
        height: 1,
        backgroundColor: '#eee',
        marginVertical: 20,
    },
    summaryBox: {
        backgroundColor: '#116D3C',
        borderRadius: 10,
        padding: 15,
        marginTop: 10,
        marginBottom: 20,
    },
    summaryItem: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    summaryLabel: {
        fontSize: 14,
        color: '#fff',
        fontWeight: '600',
    },
    summaryValue: {
        fontSize: 16,
        color: '#fff',
        fontWeight: 'bold',
    },
    submitButton: {
        backgroundColor: '#116D3C',
        padding: 16,
        borderRadius: 10,
        alignItems: 'center',
        marginTop: 30,
        marginBottom: 30,
        shadowColor: "#000",
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.2,
        shadowRadius: 4,
        elevation: 4,
    },
    submitButtonText: {
        color: '#fff',
        fontSize: 18,
        fontWeight: 'bold',
    },
    // Modal Styles
    modalOverlay: {
        flex: 1,
        justifyContent: 'flex-end',
        backgroundColor: 'rgba(0,0,0,0.5)',
    },
    modalContent: {
        backgroundColor: '#fff',
        borderTopLeftRadius: 20,
        borderTopRightRadius: 20,
        height: '60%',
        padding: 20,
    },
    modalHeader: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        marginBottom: 15,
        paddingBottom: 15,
        borderBottomWidth: 1,
        borderBottomColor: '#eee',
    },
    modalTitle: {
        fontSize: 18,
        fontWeight: 'bold',
    },
    closeText: {
        color: '#116D3C',
        fontSize: 16,
        fontWeight: 'bold',
    },
    modalItem: {
        paddingVertical: 15,
        borderBottomWidth: 1,
        borderBottomColor: '#f0f0f0',
    },
    itemTextBold: {
        fontSize: 14,
        fontWeight: 'bold',
        color: '#333',
    },
    itemText: {
        fontSize: 16,
        color: '#333',
    },
    itemSubText: {
        fontSize: 14,
        color: '#666',
    },
});
